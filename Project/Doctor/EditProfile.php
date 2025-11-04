<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");

$doctorname="";
$doctoremail="";
$doctorcontact="";
$doctoraddress="";
$Seledit="select * from tbl_doctor where doctor_id='".$_SESSION['did']."'";
$editdata=$con->query($Seledit);
$datarow=$editdata->fetch_assoc();

$doctorname   = $datarow['doctor_name'];
$doctoremail  = $datarow['doctor_email'];
$doctorcontact= $datarow['doctor_contact'];
$doctoraddress= $datarow['doctor_address'];	

if(isset($_POST['btn_update'])){
	$Name   = $_POST['txt_name'];
	$Email  = $_POST['txt_email'];
	$Contact= $_POST['txt_contact'];
	$Address= $_POST['txt_address'];

	$upQry="update tbl_doctor set 
			doctor_name='".$Name."',
			doctor_email='".$Email."',
			doctor_contact='".$Contact."',
			doctor_address='".$Address."' 
		  where doctor_id='".$_SESSION['did']."'";
	if($con->query($upQry)){
		echo "<script>alert('updated successfully');
			  window.location='Doctor.php';</script>";
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Doctor Profile</title>

<style>
/* ---------- Scoped to this page only ---------- */
.edit-doctor-page{
	display:flex;
	justify-content:center;
	align-items:start;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.edit-doctor-card{
	width:100%;
	max-width:480px;
	background:#ffffff;
	border-radius:12px;
	padding:2.5rem 3rem;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	box-sizing:border-box;
}
.edit-doctor-title{
	font-weight:700;
	font-size:1.9rem;
	color:#222831;
	margin-bottom:1.8rem;
	text-align:center;
}
.edit-doctor-form{
	display:flex;
	flex-direction:column;
	gap:1.3rem;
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
.input-field{
	padding:.6rem 1rem;
	font-size:1rem;
	border:2px solid #ccc;
	border-radius:8px;
	transition:border-color .25s ease,box-shadow .25s ease;
	outline-offset:2px;
	outline-color:transparent;
}
.input-field:focus{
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
	background:#00adb5;
	border:none;
	border-radius:8px;
	cursor:pointer;
	transition:background .3s ease;
}
.btn-submit:hover{
	background:#008a94;
}
/* ---- responsive ---- */
@media(max-width:480px){
	.edit-doctor-card{
		padding:2rem 1.5rem;
	}
}
</style>
</head>

<body>
<div class="edit-doctor-page">
  <div class="edit-doctor-card">
      <h1 class="edit-doctor-title">Edit Profile</h1>

      <form id="form1" name="form1" method="post" action="" class="edit-doctor-form">
          <div class="input-group">
              <label for="txt_name" class="input-label">Name</label>
              <input required type="text" name="txt_name" id="txt_name" value="<?php echo htmlspecialchars($doctorname); ?>" class="input-field" />
          </div>

          <div class="input-group">
              <label for="txt_email" class="input-label">Email</label>
              <input required type="email" name="txt_email" id="txt_email" value="<?php echo htmlspecialchars($doctoremail); ?>" class="input-field" />
          </div>

          <div class="input-group">
              <label for="txt_contact" class="input-label">Contact</label>
              <input required type="text" name="txt_contact" id="txt_contact" value="<?php echo htmlspecialchars($doctorcontact); ?>" class="input-field" />
          </div>

          <div class="input-group">
              <label for="txt_address" class="input-label">Address</label>
              <input required type="text" name="txt_address" id="txt_address" value="<?php echo htmlspecialchars($doctoraddress); ?>" class="input-field" />
          </div>

          <button type="submit" name="btn_update" id="btn_update" class="btn-submit">Update</button>
      </form>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>