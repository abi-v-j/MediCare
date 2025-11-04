<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");
if(isset($_GET["jid"])){
    $selQry="select * from tbl_cart where medicine_id='".$_GET['jid']."'and booking_id='".$_GET['mid']."'";
    $result=$con->query($selQry);
    if($result->num_rows > 0){
        echo "<script>alert('Medicine Already Added'); 
              window.location='ViewMedicine.php?mid={$_GET['mid']}';</script>";
    }else{
        $insQry="insert into tbl_cart(medicine_id,booking_id)values('".$_GET['jid']."','".$_GET['mid']."')";
        if($con->query($insQry)){
            echo "<script>alert('Added successfully');
                  window.location='ViewMedicine.php?mid={$_GET['mid']}';</script>";
        }
    } 
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Available Medicines</title>

<style>
.medicines-page{
	display:flex;
	justify-content:center;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.medicines-wrapper{
	width:100%;
	max-width:1000px;
	background:#ffffff;
	border-radius:12px;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	overflow:hidden;
}
.medicines-header{
	background:#00adb5;
	color:#fff;
	padding:1.2rem 1.5rem;
	font-size:1.5rem;
	font-weight:700;
	display:flex;
	justify-content:space-between;
	align-items:center;
}
.cart-link{
	background:#ffc107;
	color:#212529;
	padding:.5rem 1.2rem;
	border-radius:6px;
	font-weight:600;
	text-decoration:none;
	transition:background .25s;
}
.cart-link:hover{
	background:#e0a800;
}
.medicines-table{
	width:100%;
	border-collapse:collapse;
}
.medicines-table thead{
	background:#393e46;
	color:#fff;
}
.medicines-table th,
.medicines-table td{
	padding:.9rem 1rem;
	text-align:center;
	font-size:.95rem;
}
.medicines-table tbody tr:nth-child(even){
	background:#f1f5f8;
}
.medicines-table tbody tr:hover{
	background:#e1f4f5;
}
.medicines-table img{
	border-radius:6px;
	object-fit:cover;
}
.btn-add{
	display:inline-block;
	padding:.45rem .9rem;
	background:#28a745;
	color:#fff;
	font-weight:600;
	text-decoration:none;
	border-radius:5px;
	transition:background .25s;
}
.btn-add:hover{
	background:#218838;
}
.no-data{
	text-align:center;
	padding:2rem;
	color:#6c757d;
	font-weight:600;
}
/* ---- responsive ---- */
@media(max-width:600px){
	.medicines-table th,
	.medicines-table td{
		padding:.6rem .4rem;
		font-size:.85rem;
	}
}
</style>
</head>

<body>
<div class="medicines-page">
  <div class="medicines-wrapper">
	<div class="medicines-header">
		Available Medicines
		<a class="cart-link" href="MyCart.php?mid=<?php echo $_GET['mid']?>">My Cart</a>
	</div>

	<form id="form1" name="form1" method="post" action="">
	  <table class="medicines-table" border="1">
		<thead>
		  <tr>
			<th>SlNo</th>
			<th>Medicine Name</th>
			<th>Photo</th>
			<th>Price</th>
			<th>Description</th>
			<th>Action</th>
		  </tr>
		</thead>
		<tbody>
		 <?php
		$selQry="select * from tbl_medicine where medicalshop_id=".$_SESSION['mid'];
		$result=$con->query($selQry);
		$i=0;
		while($data=$result->fetch_assoc()){
			$i++;
		?>
			<tr>
			  <td><?php echo $i ?></td>
			  <td><?php echo $data['medicine_name']?></td>
			  <td><img src="../Assets/Files/UserPhotos/<?php echo $data['medicine_photo'] ?>"  width="100" height="100"/></td>
			 <td><?php echo $data['medicine_price']?> </td>
			  <td><?php echo $data['medicine_description']?></td>
			  <td><a class="btn-add" href="ViewMedicine.php?jid=<?php echo $data['medicine_id']?>&mid=<?php echo $_GET['mid']?>">Add to Cart</a></td>
			</tr>
		<?php } ?>
		</tbody>
	  </table>
	</form>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>