<?php
include("../Assets/connection/connection.php");
include("Head.php");
$link="";
$eid=0;
if(isset($_POST['btn_submit'])){
	$link=$_POST["txt_link"];
	$upQry="update tbl_consultation set consultation_link='".$link."', consultation_status=1 where consultation_id=".$_GET['aid'];	
	if($con->query($upQry)){
		echo "<script>alert('updated successfully'); window.location='ViewConsultation.php';</script>";
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Add Link</title>

<style>
/* ---------- Scoped to this page only ---------- */
.addlink-page{
	display:flex;
	justify-content:center;
	align-items:start;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.addlink-card{
	width:100%;
	max-width:480px;
	background:#ffffff;
	border-radius:12px;
	padding:2.5rem 3rem;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	box-sizing:border-box;
}
.addlink-title{
	font-weight:700;
	font-size:1.9rem;
	color:#222831;
	margin-bottom:1.8rem;
	text-align:center;
}
.addlink-form{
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
	.addlink-card{
		padding:2rem 1.5rem;
	}
}
</style>
</head>

<body>
<div class="addlink-page">
  <div class="addlink-card">
      <h1 class="addlink-title">Add Link</h1>

      <form id="form1" name="form1" method="post" action="" class="addlink-form">
          <div class="input-group">
              <label for="txt_link" class="input-label">Meeting Link</label>
              <input required type="text" name="txt_link" id="txt_link" value="<?php echo htmlspecialchars($link); ?>" class="input-field" />
          </div>

          <button type="submit" name="btn_submit" id="btn_submit" class="btn-submit">Submit</button>
      </form>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>