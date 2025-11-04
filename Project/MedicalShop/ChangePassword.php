<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");
$Seledit="select * from tbl_medicalshop where medicalshop_id='".$_SESSION['mid']."'";
	$editdata=$con->query($Seledit);
	$datarow=$editdata->fetch_assoc();
	$oldpass=$datarow['medicalshop_password'];
	if(isset($_POST['btn_change']))
	{
			$old=$_POST['txt_oldpass'];
				$new=$_POST['txt_newpass'];
		$retype=$_POST['txt_repass'];
		
		if($old==$oldpass)
		{
			if($new==$retype)
			
			{
				$upQry="update tbl_medicalshop set medicalshop_password='".$new."' where medicalshop_id='".$_SESSION['mid']."'";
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

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password</title>

<style>
/* ---------- Scoped to this page only ---------- */
.change-pass-page{
	display:flex;
	justify-content:center;
	align-items:start;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.change-pass-card{
	width:100%;
	max-width:420px;
	background:#ffffff;
	border-radius:12px;
	padding:2.5rem 3rem;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	box-sizing:border-box;
}
.change-pass-title{
	font-weight:700;
	font-size:1.9rem;
	color:#222831;
	margin-bottom:1.8rem;
	text-align:center;
}
.change-pass-form{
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
.btn-group{
	display:flex;
	gap:1rem;
}
.btn-submit,
.btn-cancel{
	flex:1;
	padding:.75rem 0;
	font-size:1rem;
	font-weight:700;
	border-radius:8px;
	border:none;
	cursor:pointer;
	transition:background .3s ease;
}
.btn-submit{
	background:#00adb5;
	color:#fff;
}
.btn-submit:hover{
	background:#008a94;
}
.btn-cancel{
	background:#eeeeee;
	color:#222831;
	border:2px solid #cccccc;
}
.btn-cancel:hover{
	background:#dddddd;
}
/* ---- responsive ---- */
@media(max-width:480px){
	.change-pass-card{
		padding:2rem 1.5rem;
	}
	.btn-group{
		flex-direction:column;
	}
}
</style>
</head>

<body>
<div class="change-pass-page">
  <div class="change-pass-card">
      <h1 class="change-pass-title">Change Password</h1>

      <form id="form1" name="form1" method="post" action="" class="change-pass-form" novalidate>
          <div class="input-group">
              <label for="txt_oldpass" class="input-label">Old Password</label>
              <input required type="password" name="txt_oldpass" id="txt_oldpass" placeholder="Enter your old password" class="input-field" />
          </div>

          <div class="input-group">
              <label for="txt_newpass" class="input-label">New Password</label>
              <input required type="password" name="txt_newpass" id="txt_newpass" placeholder="Enter your new password" class="input-field" />
          </div>

          <div class="input-group">
              <label for="txt_repass" class="input-label">Re-type Password</label>
              <input required type="password" name="txt_repass" id="txt_repass" placeholder="Retype your password" class="input-field" />
          </div>

          <div class="btn-group">
              <button type="submit" name="btn_change" id="btn_change" class="btn-submit">Change Password</button>
              <button type="submit" name="btn_cancel" id="btn_cancel" class="btn-cancel">Cancel</button>
          </div>
      </form>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>