<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");
if(isset($_POST["btn_submit"])){
	$Name=$_POST['txt_name'];
	$Photo=$_FILES['file_photo']['name'];
	$tempPhoto=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($tempPhoto,"../Assets/Files/UserPhotos/".$Photo);
	$Description=$_POST['txt_description'];
	$Price=$_POST['txt_price'];
	$insQry="insert into tbl_medicine(medicalshop_id,medicine_name,medicine_photo,medicine_description,medicine_price)values('".$_SESSION['mid']."','".$Name."','".$Photo."','".$Description."','".$Price."')";
	if($con->query($insQry)){
		echo "<script>alert('inserted successfully');</script>";
	}
}
if(isset($_GET["did"])){
	$delQry="delete from tbl_medicine where medicine_id=".$_GET["did"];
	if($con->query($delQry)){
		echo "<script>alert('deleted successfully'); window.location='Medicine.php';</script>";
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Medicine</title>

<style>
.medicine-page{
	display:flex;
	justify-content:center;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.medicine-wrapper{
	width:100%;
	max-width:900px;
	background:#ffffff;
	border-radius:12px;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	overflow:hidden;
}
.medicine-header{
	background:#00adb5;
	color:#fff;
	padding:1.2rem 1.5rem;
	font-size:1.5rem;
	font-weight:700;
	text-align:center;
}
.medicine-form{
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
.input-field,
.textarea-field{
	padding:.6rem 1rem;
	font-size:1rem;
	border:2px solid #ccc;
	border-radius:8px;
	transition:border-color .25s ease,box-shadow .25s ease;
	outline-offset:2px;
	outline-color:transparent;
}
.input-field:focus,
.textarea-field:focus{
	border-color:#00adb5;
	box-shadow:0 0 6px rgba(0,173,181,.5);
	outline-color:#00adb5;
}
.textarea-field{
	resize:vertical;
	min-height:90px;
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
.medicine-table{
	width:100%;
	border-collapse:collapse;
	margin-top:1.5rem;
}
.medicine-table thead{
	background:#393e46;
	color:#fff;
}
.medicine-table th,
.medicine-table td{
	padding:.9rem 1rem;
	text-align:center;
	font-size:.95rem;
}
.medicine-table tbody tr:nth-child(even){
	background:#f1f5f8;
}
.medicine-table tbody tr:hover{
	background:#e1f4f5;
}
.medicine-table img{
	border-radius:6px;
	object-fit:cover;
}
.action-links a{
	margin:0 .4rem;
	font-weight:600;
	text-decoration:none;
}
.action-links .delete{
	color:#dc3545;
}
.action-links .stock{
	color:#17a2b8;
}
.action-links a:hover{
	text-decoration:underline;
}
.no-data{
	text-align:center;
	padding:2rem;
	color:#6c757d;
	font-weight:600;
}
@media(max-width:480px){
	.medicine-form{
		padding:1.5rem;
	}
	.medicine-table th,
	.medicine-table td{
		padding:.6rem .4rem;
		font-size:.85rem;
	}
}
</style>
</head>

<body>
<div class="medicine-page">
  <div class="medicine-wrapper">
	<div class="medicine-header">Medicine</div>

	<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1" class="medicine-form">
		<div class="input-group">
			<label for="txt_name" class="input-label">Name</label>
			<input required type="text" name="txt_name" id="txt_name" class="input-field" />
		</div>

		<div class="input-group">
			<label for="file_photo" class="input-label">Photo</label>
			<input required type="file" name="file_photo" id="file_photo" class="input-field" />
		</div>

		<div class="input-group">
			<label for="txt_description" class="input-label">Description</label>
			<textarea name="txt_description" id="txt_description" cols="45" rows="5" class="textarea-field"></textarea>
		</div>

		<div class="input-group">
			<label for="txt_price" class="input-label">Price</label>
			<input required type="text" name="txt_price" id="txt_price" class="input-field" />
		</div>

		<button type="submit" name="btn_submit" id="btn_submit" class="btn-submit">Submit</button>
	</form>

	<table class="medicine-table">
		<thead>
			<tr>
				<th>SNO</th>
				<th>Name</th>
				<th>Photo</th>
				<th>Description</th>
				<th>Price</th>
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
				<td><img src="../Assets/Files/UserPhotos/<?php echo $data['medicine_photo'] ?>" width="100" height="100"/></td>
				<td><?php echo $data['medicine_description']?></td>
				<td><?php echo $data['medicine_price']?></td>
				<td class="action-links">
					<a href="Medicine.php?did=<?php echo $data['medicine_id']?>" class="delete">Delete</a>
					<a href="AddStock.php?sid=<?php echo $data['medicine_id']?>" class="stock">Stock</a>
				</td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>