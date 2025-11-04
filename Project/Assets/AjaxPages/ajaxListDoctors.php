<?php
include("../connection/connection.php");

$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$dep = isset($_POST['dep']) ? (int)$_POST['dep'] : 0;
$pid = isset($_POST['pid']) ? (int)$_POST['pid'] : 0;

$selQry = "SELECT d.doctor_id, d.doctor_name, d.doctor_email, d.doctor_contact, 
                  d.doctor_address, d.doctor_photo, k.department_name 
           FROM tbl_doctor d 
           INNER JOIN tbl_department k ON d.department_id = k.department_id 
           WHERE d.doctor_status = 1"; // Only accepted doctors

if ($search !== '') {
    $escapedSearch = $con->real_escape_string($search);
    $selQry .= " AND (d.doctor_name LIKE '%$escapedSearch%' 
                      OR d.doctor_email LIKE '%$escapedSearch%' 
                      OR d.doctor_contact LIKE '%$escapedSearch%')";
}

if ($dep !== 0) {
    $selQry .= " AND d.department_id = $dep";
}

$selQry .= " ORDER BY d.doctor_name";

$result = $con->query($selQry);
$i = 0;
$output = "";

if ($result && $result->num_rows > 0) {
    while ($data = $result->fetch_assoc()) {
        $i++;
        $photo = htmlspecialchars($data['doctor_photo']);
        $photoPath = "../Assets/Files/Doctor/Photo/" . $photo;
        $output .= "<tr>
          <td>" . $i . "</td>
          <td>" . htmlspecialchars($data['doctor_name']) . "</td>
          <td>" . htmlspecialchars($data['doctor_email']) . "</td>
          <td>" . htmlspecialchars($data['doctor_contact']) . "</td>
          <td>" . htmlspecialchars($data['doctor_address']) . "</td>
          <td><img src='$photoPath' alt='Photo' width='50' height='50'  /></td>
          <td>" . htmlspecialchars($data['department_name']) . "</td>
          <td class='list-doctor-action-cell'>
            <a href='Consultation.php?did=" . (int)$data['doctor_id'] . "&pid=$pid'>Consultation</a>
          </td>
        </tr>";
    }
} else {
    $output = "<tr><td colspan='8' style='text-align:center; padding:20px; color:#a0aec0;'>No doctors found</td></tr>";
}

echo $output;
?>