<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");
$selQry="select * from tbl_medicalshop m
 inner join tbl_place p on p.place_id=m.place_id
  inner join tbl_district d on p.district_id=d.district_id where medicalshop_id='".$_SESSION['mid']."'";
	$row=$con->query($selQry);
$data=$row->fetch_assoc();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>

<style>
/* ---------- Scoped to this page only ---------- */
.profile-page{
	display:flex;
	justify-content:center;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.profile-card{
	width:100%;
	max-width:500px;
	background:#ffffff;
	border-radius:12px;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	overflow:hidden;
}
.profile-header{
	background:#00adb5;
	color:#fff;
	padding:1.2rem 1.5rem;
	font-size:1.6rem;
	font-weight:700;
	text-align:center;
}
.profile-body{
	padding:2rem 2.5rem;
}
.profile-avatar{
	text-align:center;
	margin-bottom:1.5rem;
}
.profile-avatar img{
	width:150px;
	height:150px;
	border-radius:50%;
	object-fit:cover;
	border:4px solid #00adb5;
}
.profile-row{
	display:flex;
	justify-content:space-between;
	padding:.9rem 0;
	border-bottom:1px solid #e5e9ec;
	font-size:1rem;
}
.profile-row:last-child{
	border-bottom:none;
}
.profile-label{
	font-weight:600;
	color:#393e46;
}
.profile-value{
	color:#222831;
}
.profile-actions{
	display:flex;
	gap:1rem;
	justify-content:center;
	padding-top:1.5rem;
}
.profile-actions a{
	flex:1;
	padding:.6rem 0;
	text-align:center;
	font-weight:600;
	text-decoration:none;
	border-radius:8px;
	transition:background .3s ease,color .3s ease;
}
.btn-edit{
	background:#007bff;
	color:#fff;
}
.btn-edit:hover{
	background:#0056b3;
}
.btn-pass{
	background:#ffc107;
	color:#212529;
}
.btn-pass:hover{
	background:#e0a800;
}
/* ---- responsive ---- */
@media(max-width:480px){
	.profile-card{
		max-width:100%;
	}
	.profile-body{
		padding:1.5rem;
	}
}
</style>
</head>

<body>
<div class="profile-page">
  <div class="profile-card">
      <div class="profile-header">My Profile</div>

      <div class="profile-body">
          <div class="profile-avatar">
              <img src="../Assets/Files/UserPhotos/<?php echo htmlspecialchars($data['medicalshop_photo']); ?>" alt="Shop Photo"/>
          </div>

          <div class="profile-row">
              <span class="profile-label">NAME</span>
              <span class="profile-value"><?php echo htmlspecialchars($data['medicalshop_name']); ?></span>
          </div>

          <div class="profile-row">
              <span class="profile-label">EMAIL</span>
              <span class="profile-value"><?php echo htmlspecialchars($data['medicalshop_email']); ?></span>
          </div>

          <div class="profile-row">
              <span class="profile-label">CONTACT</span>
              <span class="profile-value"><?php echo htmlspecialchars($data['medicalshop_contact']); ?></span>
          </div>

          <div class="profile-row">
              <span class="profile-label">ADDRESS</span>
              <span class="profile-value"><?php echo htmlspecialchars($data['medicalshop_address']); ?></span>
          </div>

          <div class="profile-row">
              <span class="profile-label">DISTRICT</span>
              <span class="profile-value"><?php echo htmlspecialchars($data['district_name']); ?></span>
          </div>

          <div class="profile-row">
              <span class="profile-label">PLACE</span>
              <span class="profile-value"><?php echo htmlspecialchars($data['place_name']); ?></span>
          </div>

          <div class="profile-actions">
              <a href="EditProfile.php" class="btn-edit">Edit Profile</a>
              <a href="ChangePassword.php" class="btn-pass">Change Password</a>
          </div>
      </div>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>