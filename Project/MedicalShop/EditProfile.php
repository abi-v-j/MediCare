<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");

// Fetch current data
$medicalshopname = $medicalshopemail = $medicalshopcontact = $medicalshopaddress = "";
if(isset($_SESSION['mid'])){
    $mid = $con->real_escape_string($_SESSION['mid']);
    $sel = "SELECT * FROM tbl_medicalshop WHERE medicalshop_id='$mid'";
    $res = $con->query($sel);
    if($res && $res->num_rows){
        $row = $res->fetch_assoc();
        $medicalshopname    = $row['medicalshop_name'];
        $medicalshopemail   = $row['medicalshop_email'];
        $medicalshopcontact = $row['medicalshop_contact'];
        $medicalshopaddress = $row['medicalshop_address'];
    }
}

// Update handler
if(isset($_POST['btn_update'])){
    $name    = $con->real_escape_string($_POST['txt_name']);
    $email   = $con->real_escape_string($_POST['txt_email']);
    $contact = $con->real_escape_string($_POST['txt_contact']);
    $address = $con->real_escape_string($_POST['txt_address']);

    $upQry = "UPDATE tbl_medicalshop
              SET medicalshop_name='$name',
                  medicalshop_email='$email',
                  medicalshop_contact='$contact',
                  medicalshop_address='$address'
              WHERE medicalshop_id='{$_SESSION['mid']}'";
    if($con->query($upQry)){
        echo "<script>alert('Updated successfully');";
    }else{
        echo "<script>alert('Update failed');</script>";
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
 "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Medical Shop Profile</title>

<style>
/* ---------- Scoped to this page only ---------- */
.edit-profile-page{
    display:flex;
    justify-content:center;
    align-items:start;
    padding:3rem 1rem;
    background:#f7f9fa;
    min-height:100vh;
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.edit-profile-card{
    background:#ffffff;
    border-radius:12px;
    padding:2.5rem 3rem;
    width:100%;
    max-width:480px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    box-sizing:border-box;
}
.edit-profile-title{
    font-weight:700;
    font-size:1.8rem;
    color:#222831;
    margin-bottom:1.8rem;
    text-align:center;
}
.edit-profile-form{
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
    .edit-profile-card{
        padding:2rem 1.5rem;
    }
}
</style>
</head>

<body>
<div class="edit-profile-page">
  <div class="edit-profile-card">
      <h1 class="edit-profile-title">Edit Profile</h1>

      <form id="form1" name="form1" method="post" action="" class="edit-profile-form" novalidate>
          <div class="input-group">
              <label for="txt_name" class="input-label">Shop Name</label>
              <input required type="text" name="txt_name" id="txt_name" value="<?php echo htmlspecialchars($medicalshopname); ?>" class="input-field" />
          </div>

          <div class="input-group">
              <label for="txt_email" class="input-label">Email</label>
              <input required type="email" name="txt_email" id="txt_email" value="<?php echo htmlspecialchars($medicalshopemail); ?>" class="input-field" />
          </div>

          <div class="input-group">
              <label for="txt_contact" class="input-label">Contact</label>
              <input required type="text" name="txt_contact" id="txt_contact" value="<?php echo htmlspecialchars($medicalshopcontact); ?>" class="input-field" />
          </div>

          <div class="input-group">
              <label for="txt_address" class="input-label">Address</label>
              <input required type="text" name="txt_address" id="txt_address" value="<?php echo htmlspecialchars($medicalshopaddress); ?>" class="input-field" />
          </div>

          <button type="submit" name="btn_update" id="btn_update" class="btn-submit">Update</button>
      </form>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>