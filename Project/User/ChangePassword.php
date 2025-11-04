<?php
include("../Assets/connection/connection.php");
include("Head.php");
session_start();
$Seledit="select * from tbl_user where user_id='".$_SESSION['uid']."'";
$editdata=$con->query($Seledit);
$datarow=$editdata->fetch_assoc();
$oldpass=$datarow['user_password'];
if(isset($_POST['btn_change']))
{
    $old=$_POST['txt_oldpass'];
    $new=$_POST['txt_newpass'];
    $retype=$_POST['txt_repass'];
    
    if($old==$oldpass)
    {
        if($new==$retype)
        {
            $upQry="update tbl_user set user_password='".$new."' where user_id='".$_SESSION['uid']."'";
            if($con->query($upQry))
            {
                ?>
                <script>
                alert("updated successfully");
                window.location="ChangePassword.php";
                </script>
                <?php
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Change Password</title>
<style>
/* Scoped styles for Change Password page */

.change-password-page {
  display: flex;
  justify-content: center;
  align-items: start;
  padding: 3rem 1rem;
  background-color: #f7f9fa;
  min-height: 100vh;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.change-password-main {
  background: #ffffff;
  border-radius: 12px;
  padding: 2.5rem 3rem;
  width: 100%;
  max-width: 420px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  box-sizing: border-box;
}

.change-password-title {
  font-weight: 700;
  font-size: 1.9rem;
  color: #222831;
  margin-bottom: 1.8rem;
  text-align: center;
}

.change-password-form {
  display: flex;
  flex-direction: column;
  gap: 1.4rem;
}

.input-group {
  display: flex;
  flex-direction: column;
}

.input-label {
  font-weight: 600;
  font-size: 0.95rem;
  color: #393e46;
  margin-bottom: 0.5rem;
}

.input-field {
  padding: 0.55rem 1rem;
  font-size: 1rem;
  border: 2px solid #ccc;
  border-radius: 8px;
  transition: border-color 0.25s ease, box-shadow 0.25s ease;
  outline-offset: 2px;
  outline-color: transparent;
}

.input-field:focus {
  border-color: #00adb5;
  box-shadow: 0 0 6px rgba(0, 173, 181, 0.5);
  outline-color: #00adb5;
}

.form-btn-group {
  display: flex;
  justify-content: space-between;
  gap: 1rem;
}

.btn-submit,
.btn-cancel {
  flex: 1;
  padding: 0.75rem 0;
  font-size: 1rem;
  font-weight: 700;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  transition: background-color 0.3s ease;
  user-select: none;
}

.btn-submit {
  background-color: #00adb5;
  color: #ffffff;
}

.btn-submit:hover,
.btn-submit:focus {
  background-color: #008a94;
  outline: none;
}

.btn-cancel {
  background-color: #eeeeee;
  color: #222831;
  border: 2px solid #cccccc;
}

.btn-cancel:hover,
.btn-cancel:focus {
  background-color: #dddddd;
  outline: none;
}

/* Responsive behavior */
@media (max-width: 480px) {
  .change-password-main {
    padding: 2rem 1.5rem;
    max-width: 100%;
  }
  .form-btn-group {
    flex-direction: column;
  }
  .btn-submit,
  .btn-cancel {
    width: 100%;
  }
}
</style>
</head>
<body>
<div class="change-password-page">
  <main class="change-password-main">
    <h1 class="change-password-title">Change Password</h1>
    <form id="changePasswordForm" name="form1" method="post" action="" class="change-password-form" novalidate>
      <div class="input-group">
        <label for="txt_oldpass" class="input-label">Old Password</label>
        <input required type="password" name="txt_oldpass" id="txt_oldpass" placeholder="Enter your old password" class="input-field" required />
      </div>
      
      <div class="input-group">
        <label for="txt_newpass" class="input-label">New Password</label>
        <input required type="password" name="txt_newpass" id="txt_newpass" placeholder="Enter your new password" class="input-field" required />
      </div>
      
      <div class="input-group">
        <label for="txt_repass" class="input-label">Retype New Password</label>
        <input required type="password" name="txt_repass" id="txt_repass" placeholder="Retype your password" class="input-field" required />
      </div>
      
      <div class="form-btn-group">
        <button type="submit" name="btn_change" id="btn_change" class="btn-submit">Change Password</button>
        <button type="submit" name="btn_cancel" id="btn_cancel" class="btn-cancel">Cancel</button>
      </div>
    </form>
  </main>
</div>
</body>
</html>

<?php
include("Foot.php");
?>
