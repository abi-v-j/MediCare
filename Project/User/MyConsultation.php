<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");

function format_time($time) {
  $time = trim(preg_replace('/\s+/', '', $time));
  if (preg_match('/^(\d{1,2})(\d{2})([ap]m)$/i', $time, $matches)) {
    return $matches[1] . ':' . $matches[2] . $matches[3];
  } elseif (preg_match('/^(\d{1,2}):(\d{2})([ap]m)$/i', $time, $matches)) {
    return $time;
  } elseif (preg_match('/^(\d{1,2})([ap]m)$/i', $time, $matches)) {
    return $matches[1] . ':00' . $matches[2];
  }
  return $time;
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Consultation</title>

<style>
/* ---------- Scoped to this page only ---------- */
.consultation-page{
    display:flex;
    justify-content:center;
    padding:3rem 1rem;
    background:#f7f9fa;
    min-height:100vh;
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.consultation-wrapper{
    width:100%;
    max-width:960px;
    background:#ffffff;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    overflow:hidden;
}
.consultation-header{
    background:#00adb5;
    color:#fff;
    padding:1.2rem 1.5rem;
    font-size:1.5rem;
    font-weight:700;
    text-align:center;
}
.consultation-table{
    width:100%;
    border-collapse:collapse;
    margin:0;
}
.consultation-table thead{
    background:#393e46;
    color:#fff;
}
.consultation-table th,
.consultation-table td{
    padding:.9rem 1rem;
    text-align:center;
    font-size:.95rem;
}
.consultation-table tbody tr:nth-child(even){
    background:#f1f5f8;
}
.consultation-table tbody tr:hover{
    background:#e1f4f5;
}
.btn{
    display:inline-block;
    padding:.5rem 1rem;
    border-radius:6px;
    font-weight:600;
    text-decoration:none;
    transition:background .25s ease;
}
.btn-join{
    background:#28a745;
    color:#fff;
}
.btn-join:hover{
    background:#218838;
}
.btn-disabled{
    background:#ccc;
    color:#555;
    cursor:not-allowed;
}
.btn-prescription{
    background:#007bff;
    color:#fff;
}
.btn-prescription:hover{
    background:#0056b3;
}
.btn-rating{
    background:#ffc107;
    color:#212529;
}
.btn-rating:hover{
    background:#e0a800;
}
/* ---- responsive ---- */
@media(max-width:600px){
    .consultation-table th,
    .consultation-table td{
        padding:.6rem .4rem;
        font-size:.85rem;
    }
}
</style>
</head>

<body>
<div class="consultation-page">
  <div class="consultation-wrapper">
    <div class="consultation-header">My Consultation</div>

    <form id="form1" name="form1" method="post" action="">
      <table class="consultation-table">
        <thead>
          <tr>
            <th>SNo</th>
            <th>Doctor Name</th>
            <th>Department</th>
            <th>Email</th>
            <th>Date</th>
            <th>Reason</th>
            <th>Slot</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $selQry="SELECT * FROM tbl_consultation c 
                    INNER JOIN tbl_doctor d ON c.doctor_id=d.doctor_id 
                    INNER JOIN tbl_slote s ON c.slot_id=s.slot_id 
                    INNER JOIN tbl_patience p ON c.patience_id=p.patience_id 
                    INNER JOIN tbl_department de ON d.department_id=de.department_id 
                    INNER JOIN tbl_user u ON u.user_id=p.user_id 
                    WHERE u.user_id='".$_SESSION['uid']."' ";
          $result=$con->query($selQry);
          $i=0;
          while($data=$result->fetch_assoc()){
            $i++;
           date_default_timezone_set('Asia/Kolkata');   // switch to IST

              $from_formatted = format_time($data['slot_fromtime']);   // 00:00
              $to_formatted   = format_time($data['slot_totime']);     // 01:00

              $start   = strtotime($data['consultation_todate'] . ' ' . $from_formatted);
              $end     = strtotime($data['consultation_todate'] . ' ' . $to_formatted);
              $current = time();                                       // IST stamp

              $within_time = (($current >= $start) && ($current <= $end)) ? 'true' : 'false';

          ?>
          <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $data['doctor_name']?></td>
            <td><?php echo $data['department_name']?></td>
            <td><?php echo $data['doctor_email']?></td>
            <td><?php echo $data['consultation_todate']?></td>
            <td><?php echo $data['consultation_reason']?></td>
            <td><?php echo $data['slot_fromtime']?> - <?php echo $data['slot_totime']?></td>
            <td>
              <?php 
              if($data["consultation_status"]==0) {
                echo '<span style="color:#6c757d;font-weight:600">Please wait for confirmation</span>';
              } 
              elseif($data["consultation_status"]==1) {
                if ($within_time) {
                  echo '<a href="'.$data['consultation_link'].'" class="btn btn-join">Join Call</a>';
                } else {
                  echo '<span class="btn btn-disabled">Join (Available in Slot Time)</span>';
                }
              } 
              elseif($data["consultation_status"]==2) {
                echo '<a href="ViewPrescription.php?cid='.$data['consultation_id'].'" class="btn btn-prescription">View Prescription</a> ';
                echo '<a href="Rating.php?prodid='.$data['consultation_id'].'" class="btn btn-rating">Rating</a>';
              }
              ?>
            </td>
          </tr>
          <?php
          }
          ?>
        </tbody>
      </table>
    </form>

  </div>
</div>
</body>
</html>

<?php
include("Foot.php");
?>