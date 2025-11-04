<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");

/*  ORIGINAL PHP  */
if(isset($_POST["btn_submit"])){
	$FromTime=$_POST['txt_fromtime'];
	$ToTime=$_POST['txt_totime'];
	$insQry="insert into tbl_slote(slot_fromtime,slot_totime,doctor_id)values('".$FromTime."','".$ToTime."','".$_SESSION['did']."')";
	if($con->query($insQry)){
		echo "<script>alert('inserted successfully');</script>";
	}
}
if(isset($_GET["did"])){
	$delQry="delete from tbl_slote where slot_id=".$_GET["did"];
	if($con->query($delQry)){
		echo "<script>alert('deleted successfully'); window.location='Slote.php';</script>";
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Doctor Slot</title>

<style>
/* ----------  PAGE-SPECIFIC STYLES  ---------- */
.slot-page{
	display:flex;
	justify-content:center;
	align-items:start;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.slot-wrapper{
	width:100%;
	max-width:700px;
	background:#ffffff;
	border-radius:12px;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	overflow:hidden;
}
.slot-header{
	background:#00adb5;
	color:#fff;
	padding:1.2rem 1.5rem;
	font-size:1.5rem;
	font-weight:700;
	text-align:center;
}
.slot-form{
	padding:2rem 2.5rem;
	display:flex;
	flex-direction:column;
	gap:1.2rem;
}
.input-group{
	display:flex;
	flex-direction:column;
}
.input-label{
	font-weight:600;
	font-size:.95rem;
	color:#393e46;
	margin-bottom:.4rem;
}
.input-time{
	padding:.6rem 1rem;
	font-size:1rem;
	border:2px solid #ccc;
	border-radius:8px;
	transition:border-color .25s ease,box-shadow .25s ease;
	outline-offset:2px;
	outline-color:transparent;
}
.input-time:focus{
	border-color:#00adb5;
	box-shadow:0 0 6px rgba(0,173,181,.5);
	outline-color:#00adb5;
}
.btn-submit{
	width:100%;
	padding:.75rem 0;
	font-size:1rem;
	font-weight:700;
	color:#fff;
	background:#28a745;
	border:none;
	border-radius:8px;
	cursor:pointer;
	transition:background .3s ease;
}
.btn-submit:hover{
	background:#218838;
}
.slot-table{
	width:100%;
	border-collapse:collapse;
	margin-top:1.5rem;
}
.slot-table thead{
	background:#393e46;
	color:#fff;
}
.slot-table th,
.slot-table td{
	padding:.9rem 1rem;
	text-align:center;
	font-size:.95rem;
}
.slot-table tbody tr:nth-child(even){
	background:#f1f5f8;
}
.slot-table tbody tr:hover{
	background:#e1f4f5;
}
.btn-delete{
	display:inline-block;
	padding:.45rem .9rem;
	background:#dc3545;
	color:#fff;
	font-weight:600;
	text-decoration:none;
	border-radius:5px;
	transition:background .25s;
}
.btn-delete:hover{
	background:#c82333;
}
.no-data{
	text-align:center;
	padding:2rem;
	color:#6c757d;
	font-weight:600;
}
/* ---- responsive ---- */
@media(max-width:480px){
	.slot-form{
		padding:1.5rem;
	}
	.slot-table th,
	.slot-table td{
		padding:.6rem .4rem;
		font-size:.85rem;
	}
}
</style>
</head>

<body>
<div class="slot-page">
  <div class="slot-wrapper">
	<div class="slot-header">Doctor Slot</div>

	<form id="form1" name="form1" method="post" action="" class="slot-form">
		<div class="input-group">
			<label for="txt_fromtime" class="input-label">From Time</label>
			<input required type="time" name="txt_fromtime" id="txt_fromtime" class="input-time" />
		</div>

		<div class="input-group">
			<label for="txt_totime" class="input-label">To Time</label>
			<input required type="time" name="txt_totime" id="txt_totime" class="input-time" />
		</div>

		<button type="submit" name="btn_submit" id="btn_submit" class="btn-submit">Submit</button>
	</form>

	<table class="slot-table" border="1" align="center">
		<thead>
			<tr>
				<td>SNO</td>
				<td>From Time</td>
				<td>To Time</td>
				<td>Action</td>
			</tr>
		</thead>
		<tbody>
		<?php
		$selQry="select * from tbl_slote where doctor_id=".$_SESSION['did'];
		$result=$con->query($selQry);
		$i=0;
		while($data=$result->fetch_assoc()){
			$i++;
		?>
			<tr>
				<td><?php echo $i ?></td>
				<td><?php echo $data['slot_fromtime']?></td>
				<td><?php echo $data['slot_totime']?></td>
				<td><a class="btn-delete" href="Slote.php?did=<?php echo $data["slot_id"]?>">Delete</a></td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>