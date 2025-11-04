<?php
include("../Assets/connection/connection.php");

if(isset($_POST["btn_submit"]))
{
	
	$ToDate=$_POST['txt_date'];
	$Reason=$_POST['txt_reason'];
	$Slot=$_POST['sel_slot'];
$insQry="insert into tbl_consultation(consultation_todate,consultation_reason,slot_id,patience_id,doctor_id)values('".$ToDate."','".$Reason."','".$Slot."','".$_GET['pid']."','".$_GET['did']."')";
	if($con->query($insQry))
{
	    $insertedId = $con->insert_id; 

	?>
    <script>
	window.location="MyConsultation.php?cid=<?php echo $insertedId ?>";
	alert("inserted successfully");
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
<h1>APPOINMENT</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>ToDate</td>
      <td><label for="txt_date"></label>
      <input type="date" name="txt_date" id="txt_date" /></td>
    </tr>
    <tr>
      <td>Reason</td>
      <td><label for="txt_reason"></label>
      <textarea name="txt_reason" id="txt_reason" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td>Slot</td>
      <td><label for="sel_slot"></label>
        <select name="sel_slot" id="sel_slot">
      <option>select</option>
         <?php
	$selQry="select * from tbl_Slote where doctor_id='".$_GET['did']."'";
	$result=$con->query($selQry);
	while($data=$result->fetch_assoc())
	{
		?>
        <option value="<?php echo $data["slot_id"];?>">
        <?php echo $data["slot_fromtime"]?> - <?php echo $data["slot_totime"]?></option>
        <?php
	}
	?>
        </select>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>