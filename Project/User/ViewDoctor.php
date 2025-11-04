<?php
include("../Assets/connection/connection.php");
include("Head.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Doctor List</title>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<style>
.list-doctor-container {
    max-width: 1100px;
    margin: 20px auto;
    width: 1300px;
    padding: 0 15px;
    font-family: 'Segoe UI', system-ui, sans-serif;
}
.list-doctor-header {
    text-align: center;
    margin-bottom: 25px;
}
.list-doctor-header h1 {
    color: #1a365d;
    font-size: 2rem;
    margin-bottom: 8px;
}
.list-doctor-header p {
    color: #4a5568;
    font-size: 1.05rem;
}

/* Search Form */
.list-doctor-search-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    padding: 20px;
    margin-bottom: 25px;
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: end;
}
.list-doctor-search-label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 6px;
}
.list-doctor-search-input,
.list-doctor-search-select {
    padding: 10px 14px;
    border: 1px solid #cbd5e0;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.list-doctor-search-input {
    width: 250px;
}
.list-doctor-search-select {
    width: 200px;
}
.list-doctor-search-input:focus,
.list-doctor-search-select:focus {
    outline: none;
    border-color: #3182ce;
    box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.1);
}

/* Table Styles */
.list-doctor-table-wrapper {
    overflow-x: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    overflow: hidden;
}
.list-doctor-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}
.list-doctor-table th,
.list-doctor-table td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.list-doctor-table th {
    background-color: #edf2f7;
    color: #2d3748;
    font-weight: 600;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.list-doctor-table tbody tr:hover {
    background-color: #f8fafc;
}
.list-doctor-table td {
    color: #4a5568;
    font-size: 1rem;
}
.list-doctor-action-cell a {
    padding: 6px 12px;
    background: #ebf8ff;
    color: #3182ce;
    border: 1px solid #bee3f8;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s;
}
.list-doctor-action-cell a:hover {
    background: #bee3f8;
    color: #2a4365;
}

/* Responsive */
@media (max-width: 768px) {
    .list-doctor-container {
        width: 100%;
        padding: 0 10px;
    }
    .list-doctor-search-card {
        flex-direction: column;
        align-items: stretch;
    }
    .list-doctor-search-input,
    .list-doctor-search-select {
        width: 100%;
        box-sizing: border-box;
    }
    .list-doctor-table th,
    .list-doctor-table td {
        padding: 12px 14px;
        font-size: 0.95rem;
    }
}
</style>
<script>
$(document).ready(function(){
    loadDoctors();

    $("#txt_search").on('input', function(){
        loadDoctors();
    });

    $("#sel_department").change(function(){
        loadDoctors();
    });
});

function loadDoctors(){
    var search = $("#txt_search").val();
    var dep = $("#sel_department").val();
    var pid = "<?php echo isset($_GET['pid']) ? (int)$_GET['pid'] : 0; ?>";
    
    $.ajax({
        url: "../Assets/AjaxPages/ajaxListDoctors.php",
        method: "POST",
        data: {search: search, dep: dep, pid: pid},
        success: function(data){
            $("#doctor_table_body").html(data);
        },
        error: function() {
            $("#doctor_table_body").html("<tr><td colspan='8' style='text-align:center;color:#e53e3e;'>Error loading doctors</td></tr>");
        }
    });
}
</script>
</head>
<body>

<div class="list-doctor-container">
  <div class="list-doctor-header">
    <h1>Doctor List</h1>
    <p>Search and select a doctor for consultation</p>
  </div>

  <!-- Search & Filter Form -->
  <div class="list-doctor-search-card">
    <div>
      <div class="list-doctor-search-label">Search</div>
      <input type="text" id="txt_search" placeholder="Name, email or contact" class="list-doctor-search-input" />
    </div>
    <div>
      <div class="list-doctor-search-label">Department</div>
      <select id="sel_department" class="list-doctor-search-select">
        <option value="0">All Departments</option>
        <?php
        $selDep = "SELECT * FROM tbl_department ORDER BY department_name";
        $resDep = $con->query($selDep);
        while($datadep = $resDep->fetch_assoc()){
            echo '<option value="' . (int)$datadep['department_id'] . '">' . htmlspecialchars($datadep['department_name']) . '</option>';
        }
        ?>
      </select>
    </div>
  </div>

  <!-- Doctor Table -->
  <div class="list-doctor-table-wrapper">
    <table class="list-doctor-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>Address</th>
          <th>Photo</th>
          <th>Department</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="doctor_table_body">
        <tr>
          <td colspan="8" style="text-align: center; padding: 20px; color: #a0aec0;">
            Loading doctors...
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
<?php include("Foot.php"); ?>