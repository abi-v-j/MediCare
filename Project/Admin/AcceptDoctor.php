<?php
include("../Assets/connection/connection.php");
include("Head.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Doctors List</title>
<style>
.doctor-list-container {
    max-width: 1100px;
    margin: 20px auto;
    width: 1000px;
    padding: 0 15px;
    font-family: 'Segoe UI', system-ui, sans-serif;
}
.doctor-list-header {
    text-align: center;
    margin-bottom: 25px;
}
.doctor-list-header h1 {
    color: #1a365d;
    font-size: 2rem;
    margin-bottom: 8px;
}
.doctor-list-header p {
    color: #4a5568;
    font-size: 1.05rem;
}

/* Table Styles */
.doctor-list-table-wrapper {
    overflow-x: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    overflow: hidden;
}
.doctor-list-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}
.doctor-list-table th,
.doctor-list-table td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.doctor-list-table th {
    background-color: #edf2f7;
    color: #2d3748;
    font-weight: 600;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.doctor-list-table tbody tr:hover {
    background-color: #f8fafc;
}
.doctor-list-table td {
    color: #4a5568;
    font-size: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .doctor-list-container {
        width: 100%;
        padding: 0 10px;
    }
    .doctor-list-table-wrapper {
        border-radius: 8px;
    }
    .doctor-list-table th,
    .doctor-list-table td {
        padding: 12px 14px;
        font-size: 0.95rem;
    }
}
</style>
</head>
<body>

<div class="doctor-list-container">
  <div class="doctor-list-header">
    <h1>Doctors List</h1>
    <p>View all verified doctors in the system</p>
  </div>

  <!-- Doctor Table -->
  <div class="doctor-list-table-wrapper">
    <table class="doctor-list-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>Department</th>
          <th>Address</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $selQry = "SELECT o.doctor_id, o.doctor_name, o.doctor_email, o.doctor_contact, 
                          o.doctor_address, d.department_name
                   FROM tbl_doctor o
                   INNER JOIN tbl_department d ON o.department_id = d.department_id
                   WHERE o.doctor_status = 1
                   ORDER BY o.doctor_name";
        $result = $con->query($selQry);
        $i = 0;
        if ($result && $result->num_rows > 0) {
            while ($data = $result->fetch_assoc()) {
                $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['doctor_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($data['doctor_email'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($data['doctor_contact'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($data['department_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($data['doctor_address'], ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
          <td colspan="6" style="text-align: center; padding: 20px; color: #a0aec0;">
            No verified doctors found.
          </td>
        </tr>
        <?php
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
<?php include("Foot.php"); ?>