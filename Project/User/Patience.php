<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");
if(isset($_POST["btn_submit"]))
{
	$Name=$_POST['txt_name'];
	$Age=$_POST['txt_age'];
	$Gender=$_POST['btn_gender'];
    $Height=$_POST['txt_height'];
	$Weight=$_POST['txt_weight'];
	$Allergy=$_POST['txt_allergy'];
	$insQry="insert into tbl_patience(patience_name,patience_age,patience_gender,patience_height,patience_weight,patience_allergy,user_id)values('".$Name."','".$Age."','".$Gender."','".$Height."','".$Weight."','".$Allergy."','".$_SESSION['uid']."')";
	if($con->query($insQry))
	{
		?>
		<script>
		alert("Inserted successfully");
		</script>
		<?php
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Patient Details</title>

<style>
/* Patient Page Styles */
.patient-page {
  display: flex;
  justify-content: center;
  padding: 3rem 1rem;
  background-color: #f7f9fa;
  min-height: 100vh;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.patient-container {
  background: #fff;
  border-radius: 12px;
  padding: 2rem;
  width: 100%;
  max-width: 900px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  box-sizing: border-box;
}

.patient-title {
  text-align: center;
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 1.5rem;
  color: #222831;
}

.patient-form {
  margin-bottom: 2rem;
}

.patient-form table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 1.5rem;
}

.patient-form td {
  padding: 0.75rem;
  font-size: 1rem;
  color: #393e46;
}

.patient-form input[type="text"],
.patient-form input[type="number"],
.patient-form input[type="radio"] {
  padding: 0.5rem;
  font-size: 1rem;
  border: 2px solid #ccc;
  border-radius: 6px;
  width: 100%;
  box-sizing: border-box;
  transition: border-color 0.25s ease, box-shadow 0.25s ease;
}

.patient-form input[type="text"]:focus {
  border-color: #00adb5;
  box-shadow: 0 0 6px rgba(0, 173, 181, 0.4);
  outline: none;
}

.patient-form .gender-options {
  display: flex;
  gap: 1.2rem;
  align-items: center;
}

.patient-form input[type="submit"] {
  padding: 0.75rem 1.5rem;
  border-radius: 8px;
  border: none;
  background-color: #00adb5;
  color: #fff;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  margin-top: 1rem;
  transition: background-color 0.3s ease;
}

.patient-form input[type="submit"]:hover {
  background-color: #008a94;
}

/* Patient Records Table */
.patient-table {
  width: 100%;
  border-collapse: collapse;
}

.patient-table th,
.patient-table td {
  padding: 0.8rem;
  text-align: center;
  font-size: 0.95rem;
  border-bottom: 1px solid #e0e0e0;
}

.patient-table th {
  background-color: #00adb5;
  color: #fff;
  font-weight: 600;
  text-transform: uppercase;
}

.patient-table tr:nth-child(even) {
  background-color: #f9f9f9;
}

.patient-table a {
  display: inline-block;
  padding: 0.4rem 0.8rem;
  background-color: #393e46;
  color: #fff;
  border-radius: 6px;
  text-decoration: none;
  transition: background-color 0.3s ease;
}

.patient-table a:hover {
  background-color: #00adb5;
}
</style>
</head>

<body>
<div class="patient-page">
  <div class="patient-container">
    <h1 class="patient-title">Patient Details</h1>

    <form id="form1" name="form1" method="post" action="" class="patient-form">
      <table>
        <tr>
          <td>Name</td>
          <td><input required type="text" name="txt_name" id="txt_name" /></td>
        </tr>
        <tr>
          <td>Age</td>
          <td><input required type="text" name="txt_age" id="txt_age" /></td>
        </tr>
        <tr>
          <td>Gender</td>
          <td class="gender-options">
            <label><input type="radio" name="btn_gender" value="Male" /> Male</label>
            <label><input type="radio" name="btn_gender" value="Female" /> Female</label>
          </td>
        </tr>
        <tr>
          <td>Height</td>
          <td><input required type="text" name="txt_height" id="txt_height" /></td>
        </tr>
        <tr>
          <td>Weight</td>
          <td><input required type="text" name="txt_weight" id="txt_weight" /></td>
        </tr>
        <tr>
          <td>Allergy</td>
          <td><input required type="text" name="txt_allergy" id="txt_allergy" /></td>
        </tr>
        <tr>
          <td colspan="2" align="center">
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
          </td>
        </tr>
      </table>
    </form>

    <table class="patient-table">
      <tr>
        <th>Sno</th>
        <th>Name</th>
        <th>Age</th>
        <th>Gender</th>
        <th>Height</th>
        <th>Weight</th>
        <th>Allergy</th>
        <th>Action</th>
      </tr>
      <?php
      $selQry="select * from tbl_patience where user_id=".$_SESSION['uid'] ;
      $result=$con->query($selQry);
      $i=0;
      while($data=$result->fetch_assoc())
      {
        $i++;
      ?>
      <tr>
        <td><?php echo $i ?></td>
        <td><?php echo $data["patience_name"]?></td>
        <td><?php echo $data["patience_age"]?></td>
        <td><?php echo $data["patience_gender"]?></td>
        <td><?php echo $data["patience_height"]?></td>
        <td><?php echo $data["patience_weight"]?></td>
        <td><?php echo $data["patience_allergy"]?></td>
        <td><a href="ViewDoctor.php?pid=<?php echo $data["patience_id"]?>">View Doc</a></td>
      </tr>
      <?php
      }
      ?>
    </table>
  </div>
</div>
</body>
</html>
<?php
include("Foot.php");
?>
