<?php
include("../Assets/connection/connection.php");
include("Head.php");
$selQry="select * from tbl_patience  where patience_id='".$_GET['pid']."'";
$result=$con->query($selQry);
	$i=0;
	$data=$result->fetch_assoc();
		?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Patient Details</title>

<style>
/* ---------- Scoped to this page only ---------- */
.patient-page{
	display:flex;
	justify-content:center;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.patient-card{
	width:100%;
	max-width:600px;
	background:#ffffff;
	border-radius:12px;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	overflow:hidden;
}
.patient-header{
	background:#00adb5;
	color:#fff;
	padding:1.2rem 1.5rem;
	font-size:1.6rem;
	font-weight:700;
	text-align:center;
}
.patient-body{
	padding:2rem 2.5rem;
}
.patient-row{
	display:flex;
	justify-content:space-between;
	padding:.9rem 0;
	border-bottom:1px solid #e5e9ec;
	font-size:1rem;
}
.patient-row:last-child{
	border-bottom:none;
}
.patient-label{
	font-weight:600;
	color:#393e46;
}
.patient-value{
	color:#222831;
}
.join-call{
	display:inline-block;
	margin-top:1.5rem;
	padding:.6rem 1.2rem;
	background:#28a745;
	color:#fff;
	font-weight:600;
	text-decoration:none;
	border-radius:6px;
	transition:background .25s;
}
.join-call:hover{
	background:#218838;
}
/* ---- responsive ---- */
@media(max-width:480px){
	.patient-card{
		max-width:100%;
	}
	.patient-body{
		padding:1.5rem;
	}
}
</style>
</head>

<body>
<div class="patient-page">
  <div class="patient-card">
      <div class="patient-header">Patient Details</div>

      <div class="patient-body">
          <div class="patient-row">
              <span class="patient-label">Patient Name</span>
              <span class="patient-value"><?php echo htmlspecialchars($data["patience_name"]); ?></span>
          </div>

          <div class="patient-row">
              <span class="patient-label">Patient Age</span>
              <span class="patient-value"><?php echo htmlspecialchars($data["patience_age"]); ?></span>
          </div>

          <div class="patient-row">
              <span class="patient-label">Patient Gender</span>
              <span class="patient-value"><?php echo htmlspecialchars($data["patience_gender"]); ?></span>
          </div>

          <div class="patient-row">
              <span class="patient-label">Patient Height</span>
              <span class="patient-value"><?php echo htmlspecialchars($data["patience_height"]); ?></span>
          </div>

          <div class="patient-row">
              <span class="patient-label">Patient Weight</span>
              <span class="patient-value"><?php echo htmlspecialchars($data["patience_weight"]); ?></span>
          </div>

          <div class="patient-row">
              <span class="patient-label">Patient Allergy</span>
              <span class="patient-value"><?php echo htmlspecialchars($data["patience_allergy"]); ?></span>
          </div>


      </div>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>