<?php
include("../Assets/connection/connection.php");
include("Head.php");
if(isset($_POST["btn_submit"]))
{
	$Stock=$_POST['txt_stock'];
	$insQry="insert into tbl_stock(medicine_id,stock_count,stock_date)values('".$_GET['sid']."','".$Stock."',curdate())";
	if($con->query($insQry))
	{
		?>
		<script>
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
<title>Stock</title>

<style>
/* ---------- Scoped to this page only ---------- */
.stock-page{
	display:flex;
	justify-content:center;
	padding:3rem 1rem;
	background:#f7f9fa;
	min-height:100vh;
	font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.stock-wrapper{
	width:100%;
	max-width:700px;
	background:#ffffff;
	border-radius:12px;
	box-shadow:0 8px 20px rgba(0,0,0,.08);
	overflow:hidden;
}
.stock-header{
	background:#00adb5;
	color:#fff;
	padding:1.2rem 1.5rem;
	font-size:1.5rem;
	font-weight:700;
	text-align:center;
}
.stock-form{
	padding:2rem 2.5rem;
}
.input-group{
	display:flex;
	flex-direction:column;
	margin-bottom:1.2rem;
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
	background:#28a745;
	border:none;
	border-radius:8px;
	cursor:pointer;
	transition:background .3s ease;
}
.btn-submit:hover{
	background:#218838;
}
.stock-table{
	width:100%;
	border-collapse:collapse;
	margin-top:1.5rem;
}
.stock-table thead{
	background:#393e46;
	color:#fff;
}
.stock-table th,
.stock-table td{
	padding:.9rem 1rem;
	text-align:center;
	font-size:.95rem;
}
.stock-table tbody tr:nth-child(even){
	background:#f1f5f8;
}
.stock-table tbody tr:hover{
	background:#e1f4f5;
}
@media(max-width:480px){
	.stock-form{
		padding:1.5rem;
	}
	.stock-table th,
	.stock-table td{
		padding:.6rem .4rem;
		font-size:.85rem;
	}
}
</style>
</head>

<body>
<div class="stock-page">
  <div class="stock-wrapper">
	<div class="stock-header">Stock</div>

	<form id="form1" name="form1" method="post" action="" class="stock-form">
		<div class="input-group">
			<label for="txt_stock" class="input-label">Stock</label>
			<input required type="text" name="txt_stock" id="txt_stock" class="input-field" />
		</div>
		<button type="submit" name="btn_submit" id="btn_submit" class="btn-submit">Submit</button>
	</form>

	<table class="stock-table">
		<thead>
			<tr>
				<th>SNO</th>
				<th>Date</th>
				<th>Stock</th>
			</tr>
		</thead>
		<tbody>
		<?php
		$selQry="select * from tbl_stock where medicine_id=".$_GET['sid'];
		$result=$con->query($selQry);
		$i=0;
		while($data=$result->fetch_assoc()){
			$i++;
		?>
			<tr>
				<td><?php echo $i ?></td>
				<td><?php echo $data['stock_date']?></td>
				<td><?php echo $data['stock_count']?></td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>