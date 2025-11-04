<?php
$ServerName="localhost";
$UserName="root";
$Password="";
$Database="db_medicare";
$con=mysqli_connect($ServerName,$UserName,$Password,$Database);
if(!$con)
{
  echo "connection failed:";
}
?>