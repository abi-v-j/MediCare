<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
$mid = $_SESSION['mid']; // medicalshop id

/* ---------- change status (Pack / Ship / Deliver …) ---------------- */
if (isset($_GET['booking_id'], $_GET['status'])) {
    $bid = (int)$_GET['booking_id'];
    $st  = (int)$_GET['status'];

    $con->query("UPDATE tbl_booking SET booking_status=$st WHERE booking_id=$bid");
    ?>
    <script>
        window.location="ViewBooking.php";
    </script>
    <?php
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Received Orders</title>
<style>
/* ===========================
   Unique Scoped Styling
   =========================== */
.view-booking-page {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #f8f9fb;
    padding: 40px;
    color: #333;
}

.view-booking-page h2 {
    text-align: center;
    color: #222;
    margin-bottom: 30px;
    font-weight: 600;
    font-size: 28px;
    letter-spacing: 0.5px;
}

.view-booking-page table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    margin-bottom: 40px;
}

.view-booking-page th,
.view-booking-page td {
    border-bottom: 1px solid #e6e6e6;
    padding: 12px 10px;
    text-align: center;
    vertical-align: middle;
    font-size: 15px;
}

.view-booking-page th {
    background-color: #f1f3f6;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.view-booking-page tbody tr:hover {
    background-color: #fafafa;
    transition: 0.3s;
}

.view-booking-page img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.view-booking-page .grand {
    background-color: #f9fafc;
    font-weight: bold;
    color: #333;
}

.view-booking-page a {
    margin: 0 6px;
    text-decoration: none;
    color: #007b5e;
    font-weight: 600;
    border: 1px solid #007b5e;
    padding: 6px 10px;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.view-booking-page a:hover {
    background-color: #007b5e;
    color: #fff;
}

.view-booking-page .status-label {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    font-weight: 600;
    color: #fff;
    font-size: 13px;
}

.status-pending { background: #f39c12; }
.status-paid { background: #3498db; }
.status-packed { background: #9b59b6; }
.status-shipped { background: #1abc9c; }
.status-out { background: #e67e22; }
.status-delivered { background: #2ecc71; }

.view-booking-page .booking-header {
    background-color: #fdfdfd;
    padding: 12px;
    text-align: left;
    font-size: 15px;
    border-bottom: 1px solid #eee;
}
</style>
</head>
<body>
<div class="view-booking-page">

<h2>📦 Received Orders</h2>

<?php
/* ---------- all bookings that contain at least one medicine of THIS shop ---- */
$sel = "
   SELECT b.booking_id, b.booking_date, b.booking_amount, b.booking_status,
          u.user_name, u.user_email
   FROM tbl_booking b
   JOIN tbl_consultation co ON co.consultation_id = b.consultation_id
   JOIN tbl_patience pa ON pa.patience_id = co.patience_id
   JOIN tbl_user u ON u.user_id = pa.user_id
   JOIN tbl_cart c ON c.booking_id = b.booking_id
   JOIN tbl_medicine m ON m.medicine_id = c.medicine_id
   WHERE m.medicalshop_id = $mid
   GROUP BY b.booking_id
   ORDER BY b.booking_id DESC";

$res = $con->query($sel);
if ($res->num_rows == 0) {
    echo "<p style='text-align:center;'>No orders yet.</p>";
    exit;
}

while ($b = $res->fetch_assoc()) {
    $bid = $b['booking_id'];
?>

<table>
    <thead>
        <tr>
            <td colspan="6" class="booking-header">
                <strong>Booking #<?=$bid?></strong> | <?=$b['booking_date']?><br>
                <b>Customer:</b> <?=$b['user_name']?> (<?=$b['user_email']?>)
            </td>
        </tr>
        <tr>
            <th>#</th>
            <th>Medicine</th>
            <th>Photo</th>
            <th>Unit Price</th>
            <th>Qty</th>
            <th>Sub-total</th>
        </tr>
    </thead>

    <tbody>
    <?php
    $cartQ = "
        SELECT c.cart_quantity,
               m.medicine_name, m.medicine_photo, m.medicine_price
        FROM tbl_cart c
        JOIN tbl_medicine m ON m.medicine_id = c.medicine_id
        WHERE c.booking_id = $bid AND m.medicalshop_id = $mid";
    $cartR = $con->query($cartQ);

    $sl = 0;
    $shopTotal = 0;
    while ($row = $cartR->fetch_assoc()) {
        $sl++;
        $sub = $row['medicine_price'] * $row['cart_quantity'];
        $shopTotal += $sub;
    ?>
        <tr>
            <td><?=$sl?></td>
            <td><?=$row['medicine_name']?></td>
            <td><img src="../Assets/Files/UserPhotos/<?php echo $row['medicine_photo']?>"></td>
            <td>₹<?=$row['medicine_price']?></td>
            <td><?=$row['cart_quantity']?></td>
            <td>₹<?=number_format($sub,2)?></td>
        </tr>
    <?php } /* end cart items */ ?>
    </tbody>

    <tfoot>
        <tr class="grand">
            <td colspan="5" style="text-align:right;">Your Sub-total</td>
            <td>₹<?=number_format($shopTotal,2)?></td>
        </tr>
        <tr>
            <td colspan="6" style="text-align:left; padding:15px;">
                <strong>Status:</strong>
                <?=statusLabelStyled($b['booking_status'])?>
                <?=statusAction($b['booking_id'], $b['booking_status'])?>
            </td>
        </tr>
    </tfoot>
</table>

<?php } /* end booking */ ?>

</div>
</body>
</html>

<?php
/* ---------------- helper functions ---------------------------------------- */
function statusLabel($st){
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

function statusLabelStyled($st){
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

function statusAction($bid,$st){
    if ($st==2) return "<a href='?booking_id=$bid&status=3'>Pack Order</a>";
    if ($st==3) return "<a href='?booking_id=$bid&status=4'>Ship Order</a>";
    if ($st==4) return "<a href='?booking_id=$bid&status=5'>Out for Delivery</a>";
    if ($st==5) return "<a href='?booking_id=$bid&status=6'>Mark Delivered</a>";
    return "";
}
?>
<?php
include("Foot.php");
?>
