<?php
include("../Assets/connection/connection.php");
include("Head.php");
session_start();
$username="";
$useremail="";
$usercontact="";
$useraddress="";
$Seledit="select * from tbl_user where user_id='".$_SESSION['uid']."'";
$editdata=$con->query($Seledit);
$datarow=$editdata->fetch_assoc();
     
$username=$datarow['user_name'];
$useremail=$datarow['user_email'];
$usercontact=$datarow['user_contact'];
$useraddress=$datarow['user_address'];  


if(isset($_POST['btn_update']))
{
  $Name=$_POST['txt_name'];
  $Email=$_POST['txt_email'];
  $Contact=$_POST['txt_contact'];
  $Address=$_POST['txt_address'];
 
  $upQry="update tbl_user set user_name='".$Name."',user_email='".$Email."',user_contact='".$Contact."',user_address='".$Address."' where user_id='".$_SESSION['uid']."'";  
      if($con->query($upQry))
      {
        ?>
                <script>
        alert("updated successfully");
        window.location="MyProfile.php";
        </script>
                <?php
      }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Edit Profile</title>
<style>
/* Profile Edit Page Styles */

.edit-profile-page {
  display: flex;
  justify-content: center;
  align-items: start;
  min-height: 100vh;
  padding: 3rem 1rem;
  background-color: #f9fafb;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  box-sizing: border-box;
}

.edit-profile-container {
  background-color: #fff;
  max-width: 480px;
  width: 100%;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  padding: 2.5rem 3rem;
}

.edit-profile-title {
  font-size: 2rem;
  font-weight: 700;
  color: #222831;
  margin-bottom: 2rem;
  text-align: center;
}

.edit-profile-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-label {
  font-weight: 600;
  margin-bottom: 0.6rem;
  color: #393e46;
  font-size: 1rem;
}

.form-input {
  font-size: 1rem;
  padding: 0.55rem 1rem;
  border-radius: 8px;
  border: 2px solid #ccc;
  outline-offset: 2px;
  outline-color: transparent;
  transition: border-color 0.25s ease, box-shadow 0.25s ease;
  font-family: inherit;
}

.form-input:focus {
  border-color: #00adb5;
  box-shadow: 0 0 6px rgba(0, 173, 181, 0.5);
  outline-color: #00adb5;
}

.submit-container {
  display: flex;
  justify-content: center;
  margin-top: 1.5rem;
}

.btn-update {
  background-color: #00adb5;
  border: none;
  outline: none;
  color: #fff;
  font-weight: 700;
  padding: 0.85rem 3.5rem;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1.1rem;
  transition: background-color 0.3s ease;
}

.btn-update:hover,
.btn-update:focus {
  background-color: #008a94;
}

/* Responsive */
@media (max-width: 520px) {
  .edit-profile-container {
    padding: 2rem 1.5rem;
    max-width: 100%;
  }
}
</style>
</head>
<body>
<div class="edit-profile-page">
  <div class="edit-profile-container">
    <h1 class="edit-profile-title">Edit Profile</h1>
    <form id="form1" name="form1" method="post" action="" class="edit-profile-form" novalidate>
      
      <div class="form-group">
        <label for="txt_name" class="form-label">Name</label>
        <input required type="text" name="txt_name" id="txt_name" value="<?php echo $username;?>" class="form-input" required />
      </div>
      
      <div class="form-group">
        <label for="txt_email" class="form-label">Email</label>
        <input required type="email" name="txt_email" id="txt_email" value="<?php echo $useremail?>" class="form-input" required />
      </div>
      
      <div class="form-group">
        <label for="txt_contact" class="form-label">Contact</label>
        <input required type="text" name="txt_contact" id="txt_contact" value="<?php echo $usercontact?>" class="form-input" required />
      </div>
      
      <div class="form-group">
        <label for="txt_address" class="form-label">Address</label>
        <input required type="text" name="txt_address" id="txt_address" value="<?php echo $useraddress?>" class="form-input" required />
      </div>
      
      <div class="submit-container">
        <button type="submit" name="btn_update" id="btn_update" class="btn-update">Update</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>

<?php
include("Foot.php");
?>
