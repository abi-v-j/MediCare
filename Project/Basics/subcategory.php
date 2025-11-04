<?php
include("../Assets/connection/connection.php");

if(isset($_POST["btn_submit"]))
{
	$category=$_POST["sel_category"];
	$subcategory=$_POST["txt_subcat"];
	$insQry="insert into tbl_subcategory(subcategory_name,category_id)values('".$subcategory."','".$category."')";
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
	$delQry="delete from tbl_subcategory where subcategory_id=".$_GET["did"];
	if($con->query($delQry))
	{
?>
<script>
alert("deleted successfully");
window.location="subcategory.php";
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
      <td>category</td>
      <td>
        <label for="sel_category"></label>
        <select name="sel_category" id="sel_category">
        <option>select</option>
        <?php
	$selQry="select * from tbl_category";
	$result=$con->query($selQry);
	while($data=$result->fetch_assoc())
	{
		?>
        <option value="<?php echo $data["category_id"];?>">
        <?php echo $data["category_name"]?></option>
        <?php
	}
	?>
        </select>
      </td>
    </tr>
    </tr>
    <tr>
      <td>subcategory</td>
      <td><label for="txt_subcat"></label>
      <input type="text" name="txt_subcat" id="txt_subcat" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>slno</td>
      <td>category</td>
      <td>subcategory</td>
      <td>action</td>
    </tr>
     <?php
	$selQry="select * from tbl_subcategory p inner join tbl_category d on p.category_id=d.category_id";
	$result=$con->query($selQry);
	$i=0;
	while($data=$result->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $data["category_name"];?></td>
      <td><?php echo $data["subcategory_name"];?></td>
      <td><a href="subcategory.php?did=<?php echo $data["subcategory_id"]?>">delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  </form>
</body>
</html>