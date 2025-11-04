<?php
include("../Assets/connection/connection.php");
if(isset($_POST["btn_submit"]))
{
	$name=$_POST["txt_name"];
	$email=$_POST["txt_email"];
	$pass=$_POST["txt_pass"];
	$insQry="insert into tbl_admin(admin_name,admin_email,admin_password)values('".$name."','".$email."','".$pass."')";
    if($con->query($insQry))
	{
?>
<script>
alert("inserted successfully");
</script>
<?php
	}
}
if(isset($_GET["did"]))
{
	$delQry="delete from tbl_admin where admin_id=".$_GET["did"];
	if($con->query($delQry))
	{
	
?>
<script>
alert("deleted successfully");
window.location="AdminReg.php";
</script>
<?php
	}
}
?>






<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>name</td>
      <td><label for="txt_name"></label>
      <input required type="text" name="txt_name" id="txt_name" /></td>
    </tr>
    <tr>
      <td>email</td>
      <td><label for="txt_email"></label>
      <input required type="text" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>password</td>
      <td><label for="txt_pass"></label>
      <input required type="text" name="txt_pass" id="txt_pass" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input required type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>slno</td>
      <td>name</td>
      <td>email</td>
      <td>password</td>
      <td>action</td>
    </tr>
    <?php
	$selQry="select * from tbl_admin";
	$result=$con->query($selQry);
	$i=0;
	while($data=$result->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data["admin_name"]?></td>
      <td><?php echo $data["admin_email"]?></td>
      <td><?php echo $data["admin_password"]?></td>
      <td><a href="AdminReg.php?did=<?php echo $data["admin_id"]?>">delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>