<?php
// ajaxGetPlaces.php
include("../connection/connection.php");

$dist = isset($_POST['dist']) ? $_POST['dist'] : '0';

if($dist != "0"){
    $selPlace = "SELECT * FROM tbl_place WHERE district_id = '$dist'";
} else {
    $selPlace = "SELECT * FROM tbl_place";
}

$resPlace = $con->query($selPlace);
$output = "";
while($dataPlace = $resPlace->fetch_assoc()){
    $output .= '<option value="'.$dataPlace['place_id'].'">'.$dataPlace['place_name'].'</option>';
}

echo $output;
?>