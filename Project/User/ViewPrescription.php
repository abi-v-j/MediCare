<?php
include("../Assets/connection/connection.php");
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Prescription List</title>

<style>
/* ---------- Scoped to this page only ---------- */
.prescription-page{
    display:flex;
    justify-content:center;
    padding:3rem 1rem;
    background:#f7f9fa;
    min-height:100vh;
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.prescription-wrapper{
    width:100%;
    max-width:800px;
    background:#ffffff;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    overflow:hidden;
}
.prescription-header{
    background:#00adb5;
    color:#fff;
    padding:1.2rem 1.5rem;
    font-size:1.3rem;
    font-weight:700;
    text-align:center;
}
.prescription-table{
    width:100%;
    border-collapse:collapse;
    margin:0;
}
.prescription-table thead{
    background:#393e46;
    color:#fff;
}
.prescription-table th,
.prescription-table td{
    padding:.9rem 1rem;
    text-align:left;
    font-size:.95rem;
}
.prescription-table tbody tr:nth-child(even){
    background:#f1f5f8;
}
.prescription-table tbody tr:hover{
    background:#e1f4f5;
}
.prescription-table a{
    color:#00adb5;
    font-weight:600;
    text-decoration:none;
}
.prescription-table a:hover{
    text-decoration:underline;
}
/* ---- responsive ---- */
@media(max-width:600px){
    .prescription-table th,
    .prescription-table td{
        padding:.6rem .5rem;
        font-size:.85rem;
    }
}
</style>
</head>

<body>
<div class="prescription-page">
  <div class="prescription-wrapper">
    <div class="prescription-header">Prescription Details</div>

    <form id="form1" name="form1" method="post" action="">
      <table class="prescription-table" border="0" cellpadding="0" cellspacing="0">
        <thead>
          <tr>
            <th>SlNo</th>
            <th>Prescription</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $selQry="select * from tbl_consultation where consultation_id='".$_GET['cid']."'";
          $result=$con->query($selQry);
          $i=0;
          while($data=$result->fetch_assoc()){
            $i++;
            ?>
         <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['consultation_prescription']; ?></td>
            <td>
               <?php
                $selQry123 = "select * from tbl_booking where consultation_id = ".$data['consultation_id'];;
                $result123 = $con->query($selQry123);
                if($result123->num_rows > 0){
                    ?>
                    Requested
                    <?php
                }
                else{
                    ?>
              <a href="ViewMedicalshop.php?cid=<?php echo $data['consultation_id']; ?>">View Medicalshop</a>
                    <?php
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