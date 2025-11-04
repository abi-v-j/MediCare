<?php
include("../Assets/connection/connection.php");
$category=" ";
$eid=0;
if(isset($_POST["btn_submit"]))
{
	$category=$_POST["txt_cate"];
	$eid=$_POST["txt_eid"];
	if($eid==0)
	{
	
	$insQry="insert into tbl_category(category_name)values('".$category."')";
    if($con->query($insQry))
	{
?>
<script>
alert("inserted successfully");
</script>
<?php
	}
}
else
{
	$upQry="update tbl_category set category_name='".$category."' where category_id=".$eid;
	if($con->query($upQry))
			{
				?>
                <script>
				alert("updated successfully");
				</script>
			<?php
            
            }
		}
}
if(isset($_GET["did"]))
{
	$delQry="delete from tbl_category where category_id=".$_GET["did"];
	if($con->query($delQry))
	{
	?>
	<script>
	alert("deleted successfully");
	window.location="category.php";
	</script>
	<?php
	}
}
if(isset($_GET["eid"]))
{
	 $Seledit="select * from tbl_category where category_id=".$_GET["eid"];
	$editdata=$con->query($Seledit);
	$datarow=$editdata->fetch_assoc();	
	$district=$datarow["category_name"];
	$eid=$datarow["category_id"];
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
      <td width="84">category</td>
      <td width="100"><label for="txt_cate"></label>
      <input type="text" name="txt_cate" id="txt_cate" value="<?php echo $category;?>" />
       <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid;?>" /></td>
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
      <td>action</td>
    </tr>
    <?php
	$selQry="select *from tbl_category";
	$result=$con->query($selQry);
	$i=0;
	while($data=$result->fetch_assoc())
	{
		$i++;
	?>
	
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data["category_name"]?></td>
      <td><a href="Category.php?did=<?php echo $data["category_id"]?>">delete</a>
      <a href="Category.php?eid=<?php echo $data["category_id"]?>">edit</a></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>