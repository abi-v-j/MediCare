<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
$uid = (int)$_SESSION['uid'];   // logged-in user
if (isset($_GET['bid'])) {
   $_SESSION['bid']=$_GET['bid'];
   ?>
   <script>
    window.location="Payment.php";
   </script>
   <?php
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>My Medicine Bookings</title>
<style>
/* ===========================
   Unique Scoped Custom Styling
   =========================== */
.my-bookings-page {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #f7f9fc;
    padding: 40px;
    color: #333;
}

.my-bookings-page h2 {
    text-align: center;
    color: #222;
    margin-bottom: 30px;
    font-weight: 600;
    font-size: 28px;
    letter-spacing: 0.5px;
}

.my-bookings-page table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 40px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

.my-bookings-page th,
.my-bookings-page td {
    border-bottom: 1px solid #e6e6e6;
    padding: 12px 10px;
    text-align: center;
    vertical-align: middle;
    font-size: 15px;
}

.my-bookings-page th {
    background-color: #f1f3f6;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.my-bookings-page tbody tr:hover {
    background-color: #fafafa;
    transition: 0.3s;
}

.my-bookings-page img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.my-bookings-page .grand {
    background-color: #f9fafc;
    font-weight: bold;
    color: #333;
}

.my-bookings-page a {
    text-decoration: none;
    font-weight: 600;
    border-radius: 6px;
    padding: 6px 10px;
    display: inline-block;
    transition: all 0.3s ease;
}

.my-bookings-page a:hover {
    transform: translateY(-1px);
}

.my-bookings-page .pay-btn {
    color: #fff;
    background-color: #007b5e;
    border: 1px solid #007b5e;
}

.my-bookings-page .pay-btn:hover {
    background-color: #005f47;
}

.my-bookings-page .rating-btn {
    color: #fff;
    background-color: #f39c12;
    border: 1px solid #f39c12;
}

.my-bookings-page .rating-btn:hover {
    background-color: #c87e0a;
}

.my-bookings-page .status-label {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    font-weight: 600;
    color: #fff;
    font-size: 13px;
}

.status-pending { background: #e67e22; }
.status-paid { background: #3498db; }
.status-packed { background: #9b59b6; }
.status-shipped { background: #1abc9c; }
.status-out { background: #f39c12; }
.status-delivered { background: #2ecc71; }

.my-bookings-page .booking-header {
    background-color: #fdfdfd;
    padding: 12px;
    text-align: left;
    font-size: 15px;
    border-bottom: 1px solid #eee;
}
</style>
</head>
<body>
<div class="my-bookings-page">

<h2>💊 My Medicine Bookings</h2>

<?php
/* ---------- bookings that belong to THIS user ----------------------------- */
$selBookings = "
    SELECT b.booking_id, b.booking_date, b.booking_amount, b.booking_status
    FROM tbl_booking b
    JOIN tbl_consultation co ON co.consultation_id = b.consultation_id
    JOIN tbl_patience p ON p.patience_id = co.patience_id
    WHERE p.user_id = $uid
    ORDER BY b.booking_id DESC";

$resBookings = $con->query($selBookings);
if ($resBookings->num_rows == 0) {
    echo "<p style='text-align:center;'>No bookings found.</p>";
    exit;
}

while ($b = $resBookings->fetch_assoc()) {
    $bid = $b['booking_id'];
?>

<table>
    <thead>
        <tr>
            <td colspan="7" class="booking-header">
                <strong>Booking #<?=$bid?></strong> | Date: <?=$b['booking_date']?>
            </td>
        </tr>
        <tr>
            <th>#</th>
            <th>Medicine</th>
            <th>Photo</th>
            <th>Unit Price</th>
            <th>Qty</th>
            <th>Sub-total</th>
            <th>Medical Shop</th>
        </tr>
    </thead>

    <tbody>
    <?php
    $selCart = "
        SELECT c.cart_quantity,
               m.medicine_name, m.medicine_photo, m.medicine_price,
               s.medicalshop_name, s.medicalshop_email,s.medicalshop_id
        FROM tbl_cart c
        JOIN tbl_medicine m ON m.medicine_id = c.medicine_id
        JOIN tbl_medicalshop s ON s.medicalshop_id = m.medicalshop_id
        WHERE c.booking_id = $bid";
    $resCart = $con->query($selCart);

    $sl = 0;
    while ($row = $resCart->fetch_assoc()) {
        $sl++;
        $sub = $row['medicine_price'] * $row['cart_quantity'];
    ?>
        <tr>
            <td><?=$sl?></td>
            <td><?=$row['medicine_name']?></td>
            <td><img src="../Assets/Files/Medicine/<?=$row['medicine_photo']?>"></td>
            <td>₹<?=$row['medicine_price']?></td>
            <td><?=$row['cart_quantity']?></td>
            <td>₹<?=number_format($sub,2)?></td>
            <td><?=$row['medicalshop_name']?><br>
                <small><?=$row['medicalshop_email']?></small><br>
                <?php if($b['booking_status']==6){ ?>
                    <a href="RatingMedicalShop.php?prodid=<?=$row['medicalshop_id']?>" class="rating-btn">Rating</a>
                <?php } ?>
            </td>
        </tr>
    <?php } /* end cart */ ?>
    </tbody>

    <tfoot>
        <tr class="grand">
            <td colspan="5" style="text-align:right;">Grand Total</td>
            <td>₹<?=number_format($b['booking_amount'],2)?></td>
            <td>
                <?=bookingStatusStyled($b['booking_status'])?>
                <?php if($b['booking_status']==1){ ?>
                    <a href="MyBooking.php?bid=<?=$b['booking_id']?>" class="pay-btn">Pay</a>
                <?php } ?>
            </td>
        </tr>
    </tfoot>
</table>

<?php } /* end booking */ ?>

</div>
</body>
</html>

<?php
/* ---------------- helper ---------------------------------------- */
function bookingStatus($st){
    switch($st){
        case 1: return "Payment Pending";
        case 2: return "Payment Completed";
        case 3: return "Packed";
        case 4: return "Shipped";
        case 5: return "Out for Delivery";
        case 6: return "Delivered";
        default: return "Unknown";
    }
}

function bookingStatusStyled($st){
    switch($st){
        case 1: return "<span class='status-label status-pending'>Payment Pending</span>";
        case 2: return "<span class='status-label status-paid'>Payment Completed</span>";
        case 3: return "<span class='status-label status-packed'>Packed</span>";
        case 4: return "<span class='status-label status-shipped'>Shipped</span>";
        case 5: return "<span class='status-label status-out'>Out for Delivery</span>";
        case 6: return "<span class='status-label status-delivered'>Delivered</span>";
        default: return "<span class='status-label'>Unknown</span>";
    }
}
?>
<?php
include("Foot.php");
?>
