<?php
include("../Assets/connection/connection.php");
include("Head.php");

if(isset($_GET["mid"]) && isset($_GET["cid"])){
    $mid  = $con->real_escape_string($_GET["mid"]);
    $cid  = $con->real_escape_string($_GET["cid"]);
    $insQry="INSERT INTO tbl_booking(medicalshop_id,consultation_id,booking_date)
             VALUES('$mid','$cid',CURDATE())";
    if($con->query($insQry)){
        echo "<script>alert('Requested successfully');</script>";
    }else{
        echo "<script>alert('Request failed');</script>";
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
 "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Medical Shop List</title>
<script src="../Assets/JQ/jQuery.js"></script>

<!-- =====  PAGE-SPECIFIC STYLES  ===== -->
<style>
.medicalshop-page{
    display:flex;
    justify-content:center;
    padding:3rem 1rem;
    background:#f7f9fa;
    min-height:100vh;
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.medicalshop-wrapper{
    width:100%;
    max-width:1000px;
    background:#ffffff;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    overflow:hidden;
}
.medicalshop-header{
    background:#00adb5;
    color:#fff;
    padding:1.2rem 1.5rem;
    font-size:1.4rem;
    font-weight:700;
    text-align:center;
}
.filter-bar{
    display:flex;
    flex-wrap:wrap;
    gap:1rem;
    padding:1.2rem 1.5rem;
    background:#fafbfc;
    border-bottom:1px solid #e5e9ec;
}
.filter-bar input,
.filter-bar select{
    flex:1 1 200px;
    padding:.6rem .8rem;
    border:2px solid #ccc;
    border-radius:6px;
    font-size:.95rem;
    transition:border-color .25s;
}
.filter-bar input:focus,
.filter-bar select:focus{
    outline:none;
    border-color:#00adb5;
}
.medicalshop-table{
    width:100%;
    border-collapse:collapse;
}
.medicalshop-table thead{
    background:#393e46;
    color:#fff;
}
.medicalshop-table th,
.medicalshop-table td{
    padding:.9rem 1rem;
    text-align:center;
    font-size:.95rem;
}
.medicalshop-table tbody tr:nth-child(even){
    background:#f1f5f8;
}
.medicalshop-table tbody tr:hover{
    background:#e1f4f5;
}
.btn-request{
    display:inline-block;
    padding:.45rem .9rem;
    background:#28a745;
    color:#fff;
    border-radius:5px;
    font-weight:600;
    text-decoration:none;
    transition:background .25s;
}
.btn-request:hover{
    background:#218838;
}
.no-data{
    text-align:center;
    padding:2rem;
    color:#6c757d;
    font-weight:600;
}
/* ---- responsive ---- */
@media(max-width:600px){
    .medicalshop-table th,
    .medicalshop-table td{
        padding:.6rem .4rem;
        font-size:.85rem;
    }
}
</style>

<script>
$(function(){
    const cid = "<?php echo isset($_GET['cid'])? $_GET['cid'] : ''; ?>";   // consultation id

    loadPlaces();
    loadMedicalshops();

    $("#txt_search").on('keyup change', loadMedicalshops);
    $("#sel_district, #sel_place").on('change', function(){
        if(this.id==='sel_district') loadPlaces();
        loadMedicalshops();
    });

    function loadPlaces(){
        $.post("../Assets/AjaxPages/ajaxGetPlaces.php",
               {dist:$("#sel_district").val()},
               function(data){
                   $("#sel_place").html('<option value="0">All Places</option>'+data);
               });
    }
    function loadMedicalshops(){
        $.post("../Assets/AjaxPages/ajaxListMedicalshops.php",
               {
                   search:$("#txt_search").val(),
                   dist:$("#sel_district").val(),
                   place:$("#sel_place").val(),
                   cid:cid
               },
               function(data){
                   $("#medicalshop_table_body").html(data);
               });
    }
});
</script>
</head>

<body>
<div class="medicalshop-page">
  <div class="medicalshop-wrapper">
      <div class="medicalshop-header">Choose Medical Shop</div>

      <div class="filter-bar">
          <input type="text" id="txt_search" placeholder="Search by name, contact or address">
          <select id="sel_district">
              <option value="0">All Districts</option>
              <?php
              $selDist = "SELECT * FROM tbl_district ORDER BY district_name";
              $resDist = $con->query($selDist);
              while($dataDist = $resDist->fetch_assoc()){
                  echo '<option value="'.$dataDist['district_id'].'">'.$dataDist['district_name'].'</option>';
              }
              ?>
          </select>
          <select id="sel_place">
              <option value="0">All Places</option>
          </select>
      </div>

      <table class="medicalshop-table" border="0" cellpadding="0" cellspacing="0">
          <thead>
              <tr>
                  <th>SlNo</th>
                  <th>Name</th>
                  <th>Contact</th>
                  <th>Address</th>
                  <th>Photo</th>
                  <th>District</th>
                  <th>Place</th>
                  <th>Action</th>
              </tr>
          </thead>
          <tbody id="medicalshop_table_body">
              <!-- rows injected by AJAX -->
          </tbody>
      </table>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>