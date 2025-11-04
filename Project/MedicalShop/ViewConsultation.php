<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Patient Prescriptions</title>

<style>
/* ---------- Scoped to this page only ---------- */
.prescriptions-page{
	display:flex;
	justify-content:center;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.prescriptions-wrapper{
	width:100%;
	max-width:960px;
	background:#ffffff;
	border-radius:12px;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	overflow:hidden;
}
.prescriptions-header{
	background:#00adb5;
	color:#fff;
	padding:1.2rem 1.5rem;
	font-size:1.5rem;
	font-weight:700;
	text-align:center;
}
.prescriptions-table{
	width:100%;
	border-collapse:collapse;
}
.prescriptions-table thead{
	background:#393e46;
	color:#fff;
}
.prescriptions-table th,
.prescriptions-table td{
	padding:.9rem 1rem;
	text-align:center;
	font-size:.95rem;
}
.prescriptions-table tbody tr:nth-child(even){
	background:#f1f5f8;
}
.prescriptions-table tbody tr:hover{
	background:#e1f4f5;
}
.prescriptions-table a{
	display:inline-block;
	padding:.45rem .9rem;
	background:#007bff;
	color:#fff;
	font-weight:600;
	text-decoration:none;
	border-radius:5px;
	transition:background .25s;
}
.prescriptions-table a:hover{
	background:#0056b3;
}
.no-data{
	text-align:center;
	padding:2rem;
	color:#6c757d;
	font-weight:600;
}
/* ---- responsive ---- */
@media(max-width:600px){
	.prescriptions-table th,
	.prescriptions-table td{
		padding:.6rem .4rem;
		font-size:.85rem;
	}
}
</style>
</head>

<body>
<div class="prescriptions-page">
  <div class="prescriptions-wrapper">
	<div class="prescriptions-header">Patient Prescriptions</div>

	<form id="form1" name="form1" method="post" action="">
	  <table class="prescriptions-table">
		<thead>
		  <tr>
			<th>SlNo</th>
			<th>Patient Name</th>
			<th>Prescription</th>
			<th>Doctor Name</th>
			<th>Action</th>
		  </tr>
		</thead>
		<tbody>
		 <?php
		$selQry="select * from tbl_booking b inner join tbl_consultation c on b.consultation_id=c.consultation_id inner join tbl_patience p on c.patience_id=p.patience_id inner join tbl_doctor d on c.doctor_id=d.doctor_id where b.booking_status = 0 and  b.medicalshop_id=".$_SESSION['mid'];
		$result=$con->query($selQry);
		$i=0;
		while($data=$result->fetch_assoc()){
			$i++;
		?>
			<tr>
			  <td><?php echo $i ?></td>
			  <td><?php echo $data['patience_name']?></td>
			  <td><?php echo $data['consultation_prescription']?></td>
			  <td><?php echo $data['doctor_name']?></td>
			  <td><a href="ViewMedicine.php?mid=<?php echo $data['booking_id']; ?>">View Medicine</a></td>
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