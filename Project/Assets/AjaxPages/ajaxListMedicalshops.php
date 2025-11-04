<?php
include("../connection/connection.php");

$search = isset($_POST['search']) ? $con->real_escape_string($_POST['search']) : '';
$dist   = isset($_POST['dist'])   ? $con->real_escape_string($_POST['dist'])   : '0';
$place  = isset($_POST['place'])  ? $con->real_escape_string($_POST['place'])  : '0';
$cid    = isset($_POST['cid'])    ? $con->real_escape_string($_POST['cid'])    : '';

$selQry = "SELECT * FROM tbl_medicalshop m
           INNER JOIN tbl_place p ON p.place_id=m.place_id
           INNER JOIN tbl_district d ON d.district_id=p.district_id
           WHERE medicalshop_status=1 and  1=1 ";

if($search != "")
    $selQry .= " AND (medicalshop_name LIKE '%$search%' OR medicalshop_contact LIKE '%$search%' OR medicalshop_address LIKE '%$search%')";

if($dist != "0") $selQry .= " AND p.district_id = '$dist'";
if($place!= "0") $selQry .= " AND m.place_id    = '$place'";

$selQry .= " ORDER BY medicalshop_name";
$result = $con->query($selQry);
$i=0;
$output='';

if($result->num_rows > 0){
    while($data = $result->fetch_assoc()){
        $i++;
        ?>
       
       <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['medicalshop_name']; ?></td>
            <td><?php echo $data['medicalshop_contact']; ?></td>
            <td><?php echo $data['medicalshop_address']; ?></td>
            <td>
                <img src="../Assets/Files/Doctor/<?php echo $data['medicalshop_photo']; ?>" width="60" height="60" style="border-radius:4px;"/>
            </td>
            <td><?php echo $data['district_name']; ?></td>
            <td><?php echo $data['place_name']; ?></td>
            <td>
               
                         <a class="btn-request" href="ViewMedicalshop.php?mid=<?php echo $data['medicalshop_id']; ?>&cid=<?php echo $cid; ?>">Request</a>
                  
            </td>
</tr>
<?php

    }
}else{
   echo $output = '<tr><td colspan="8" class="no-data">No medical shops found</td></tr>';
}
?>