<?php
include("../Assets/connection/connection.php");
$password="";
if(isset($_POST["btn_submit"]))
{
	$Email=$_POST['txt_email'];
	$SecurityQn=$_POST['sel_securityqn'];
	$Answer=$_POST['txt_answer'];
	$selQry="select * from tbl_user where user_email='".$Email."' and user_sqn='".$SecurityQn."' and user_answer='".$Answer."'";
	$row=$con->query($selQry);
$data=$row->fetch_assoc();
$password= $data["user_password"];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h1 align="center">FORGOT PASSWORD</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input required type="text" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>SecurityQn</td>
      <td><label for="txt_securityqn"></label>
       <select name="sel_securityqn" id="sel_securityqn">
      <option>---select---</option>
       <option value="favourite food">Favourite Food</option>
        <option value="favourite food">Favourite Flower</option>
      
      </select></td>
    </tr>
    <tr>
      <td>Answer</td>
      <td><label for="txt_answer"></label>
      <input required type="text" name="txt_answer" id="txt_answer" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input required type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><?php echo $password?></td>
    </tr>
  </table>
</form>
</body>
</html>