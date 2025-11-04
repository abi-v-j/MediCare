<?php
// getAvailableSlots.php
include("../connection/connection.php");

if(isset($_POST['date']) && isset($_POST['did'])) {
    $chosenDate = $_POST['date'];
    $did = $_POST['did'];
    
    // Calculate total slots
    $totalQry = "SELECT COUNT(*) AS total FROM tbl_slote WHERE doctor_id = '$did'";
    $totalResult = $con->query($totalQry);
    $totalRow = $totalResult->fetch_assoc();
    $total = $totalRow['total'];
    
    // Calculate booked slots (distinct)
    $bookedQry = "SELECT COUNT(DISTINCT slot_id) AS booked FROM tbl_consultation WHERE doctor_id = '$did' AND consultation_todate = '$chosenDate'";
    $bookedResult = $con->query($bookedQry);
    $bookedRow = $bookedResult->fetch_assoc();
    $booked = $bookedRow['booked'];
    
    $availableCount = $total - $booked;
    
    // Get available slots
    $selQry = "SELECT s.* FROM tbl_slote s 
               LEFT JOIN tbl_consultation c ON s.slot_id = c.slot_id 
               AND c.consultation_todate = '$chosenDate' AND c.doctor_id = '$did'
               WHERE s.doctor_id = '$did' AND c.consultation_id IS NULL";
    $result = $con->query($selQry);
    
    $options = '<option value="">select</option>';
    while($data = $result->fetch_assoc()) {
        $options .= '<option value="' . $data["slot_id"] . '">';
        $options .= $data["slot_fromtime"] . ' - ' . $data["slot_totime"];
        $options .= '</option>';
    }
    
    echo json_encode(array('options' => $options, 'count' => $availableCount));
}
?>