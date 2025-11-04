<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Doctor Consultations</title>

<style>
/* ---------- Scoped to this page only ---------- */
.consults-page{
	display:flex;
	justify-content:center;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.consults-wrapper{
	width:100%;
	max-width:1200px;
	background:#ffffff;
	border-radius:12px;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	overflow:hidden;
}
.consults-header{
	background:#00adb5;
	color:#fff;
	padding:1.2rem 1.5rem;
	font-size:1.5rem;
	font-weight:700;
	display:flex;
	justify-content:space-between;
	align-items:center;
}
.create-meet{
	background:#ffc107;
	color:#212529;
	padding:.5rem 1.2rem;
	border-radius:6px;
	font-weight:600;
	text-decoration:none;
	transition:background .25s;
}
.create-meet:hover{
	background:#e0a800;
}
.consults-table{
	width:100%;
	border-collapse:collapse;
}
.consults-table thead{
	background:#393e46;
	color:#fff;
}
.consults-table th,
.consults-table td{
	padding:.9rem 1rem;
	text-align:center;
	font-size:.95rem;
}
.consults-table tbody tr:nth-child(even){
	background:#f1f5f8;
}
.consults-table tbody tr:hover{
	background:#e1f4f5;
}
.action-links a{
	display:inline-block;
	margin:.2rem .3rem;
	padding:.45rem .9rem;
	font-weight:600;
	text-decoration:none;
	border-radius:5px;
	transition:background .25s;
}
.btn-view{
	background:#007bff;
	color:#fff;
}
.btn-view:hover{
	background:#0056b3;
}
.btn-link{
	background:#17a2b8;
	color:#fff;
}
.btn-link:hover{
	background:#138496;
}
.btn-join{
	background:#28a745;
	color:#fff;
}
.btn-join:hover{
	background:#218838;
}
.btn-pres{
	background:#6c757d;
	color:#fff;
}
.btn-pres:hover{
	background:#5a6268;
}
.no-data{
	text-align:center;
	padding:2rem;
	color:#6c757d;
	font-weight:600;
}
/* ---- responsive ---- */
@media(max-width:600px){
	.consults-table th,
	.consults-table td{
		padding:.6rem .4rem;
		font-size:.85rem;
	}
}
</style>
</head>

<body>
<div class="consults-page">
  <div class="consults-wrapper">
	<div class="consults-header">
		Consultation List
		<a class="create-meet" href="https://meet.google.com/landing?pli=1" target="_blank">Create a meeting</a>
	</div>

	<form id="form1" name="form1" method="post" action="">
	  <table class="consults-table" border="1">
		<thead>
		  <tr>
			<td>Sno</td>
			<td>Patient Name</td>
			<td>Contact</td>
			<td>Email</td>
			<td>ToDate</td>
			<td>Reason</td>
			<td>Slot</td>
			<td>Action</td>
		  </tr>
		</thead>
		<tbody>
		 <?php
		$selQry="select * from tbl_consultation c 
				 inner join tbl_patience p on c.patience_id=p.patience_id 
				 inner join tbl_user u on p.user_id=u.user_id 
				 inner join tbl_slote s on c.slot_id=s.slot_id 
				 where c.doctor_id=".$_SESSION['did'];
		$result=$con->query($selQry);
		$i=0;
		while($data=$result->fetch_assoc()){
			$i++;
		?>
			<tr>
			  <td><?php echo $i ?></td>
			  <td><?php echo $data['patience_name']?></td>
			  <td><?php echo $data['user_contact']?></td>
			  <td><?php echo $data['user_email']?></td>
			  <td><?php echo $data['consultation_todate']?></td>
			  <td><?php echo $data['consultation_reason']?></td>
			  <td><?php echo $data['slot_fromtime']." - ".$data['slot_totime']?></td>
			  <td class="action-links">
				  <a class="btn-view" href="PatientDetails.php?pid=<?php echo $data['patience_id']?>">View Details</a>
				  <?php if($data["consultation_status"]==0){ ?>
					<a class="btn-link" href="AddLink.php?aid=<?php echo $data['consultation_id']?>">Add Link</a>
				  <?php } ?>
				  <?php if($data["consultation_status"]==1){ ?>
					<a class="btn-join" href="<?php echo $data['consultation_link']?>" target="_blank">Join Call</a>
				  <?php } ?>
				  <a class="btn-pres" href="AddPrescription.php?aid=<?php echo $data['consultation_id']?>">Add Prescription</a>
			  </td>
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