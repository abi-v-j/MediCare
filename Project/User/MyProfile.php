<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");
$selQry="select * from tbl_user u
 inner join tbl_place p on u.place_id=p.place_id
  inner join tbl_district d on p.district_id=d.district_id where user_id='".$_SESSION['uid']."'";
$row=$con->query($selQry);
$data=$row->fetch_assoc();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>

<style>
/* Profile Page Styles */
.profile-page {
  display: flex;
  justify-content: center;
  padding: 3rem 1rem;
  background-color: #f7f9fa;
  min-height: 100vh;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.profile-card {
  background: #fff;
  border-radius: 12px;
  padding: 2rem 2.5rem;
  width: 100%;
  max-width: 500px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  box-sizing: border-box;
}

.profile-title {
  font-size: 2rem;
  font-weight: 700;
  text-align: center;
  color: #222831;
  margin-bottom: 1.5rem;
}

.profile-photo {
  display: flex;
  justify-content: center;
  margin-bottom: 1.5rem;
}

.profile-photo img {
  border-radius: 50%;
  width: 140px;
  height: 140px;
  object-fit: cover;
  border: 4px solid #00adb5;
}

.profile-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 1.5rem;
}

.profile-table td {
  padding: 0.8rem;
  border-bottom: 1px solid #e0e0e0;
  font-size: 1rem;
  color: #393e46;
}

.profile-table td:first-child {
  font-weight: 600;
  width: 40%;
  color: #222831;
}

.profile-actions {
  display: flex;
  justify-content: space-between;
  gap: 1rem;
}

.profile-actions a {
  flex: 1;
  text-align: center;
  padding: 0.75rem 0;
  border-radius: 8px;
  font-weight: 600;
  font-size: 1rem;
  text-decoration: none;
  transition: background-color 0.3s ease;
}

.profile-actions a:first-child {
  background-color: #eeeeee;
  color: #222831;
  border: 2px solid #cccccc;
}

.profile-actions a:first-child:hover {
  background-color: #dddddd;
}

.profile-actions a:last-child {
  background-color: #00adb5;
  color: #fff;
}

.profile-actions a:last-child:hover {
  background-color: #008a94;
}

/* Mobile view */
@media (max-width: 480px) {
  .profile-card {
    padding: 1.5rem;
  }
  .profile-actions {
    flex-direction: column;
  }
}
</style>
</head>

<body>
<div class="profile-page">
  <div class="profile-card">
    <h1 class="profile-title">My Profile</h1>
    <div class="profile-photo">
      <img src="../Assets/Files/UserPhotos/<?php echo $data['user_photo']?>" alt="User Photo"/>
    </div>
    <table class="profile-table">
      <tr>
        <td>Name</td>
        <td><?php echo $data['user_name'];?></td>
      </tr>
      <tr>
        <td>Email</td>
        <td><?php echo $data['user_email'];?></td>
      </tr>
      <tr>
        <td>Contact</td>
        <td><?php echo $data['user_contact'];?></td>
      </tr>
      <tr>
        <td>Address</td>
        <td><?php echo $data['user_address'];?></td>
      </tr>
      <tr>
        <td>District</td>
        <td><?php echo $data['district_name'];?></td>
      </tr>
      <tr>
        <td>Place</td>
        <td><?php echo $data['place_name'];?></td>
      </tr>
    </table>
    <div class="profile-actions">
      <a href="EditProfile.php">Edit Profile</a>
      <a href="ChangePassword.php">Change Password</a>
    </div>
  </div>
</div>
</body>
</html>

<?php
include("Foot.php");
?>
