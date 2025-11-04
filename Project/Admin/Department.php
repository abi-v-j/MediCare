<?php
include("../Assets/connection/connection.php");
include("Head.php");

/* ---------- INSERT ---------- */
if (isset($_POST['btn_submit'])) {
    $dept = trim($_POST['txt_department']);
    if ($dept === '') {
        echo "<script>alert('Department name cannot be empty');</script>";
    } else {
        // Duplication check
        $escapedDept = $con->real_escape_string($dept);
        $dupCheckQry = "SELECT department_id FROM tbl_department WHERE department_name='$escapedDept'";
        $dupResult = $con->query($dupCheckQry);
        if ($dupResult && $dupResult->num_rows > 0) {
            echo "<script>alert('Department already exists. Please enter a unique name.');</script>";
        } else {
            $insQry = "INSERT INTO tbl_department(department_name) VALUES('$escapedDept')";
            if ($con->query($insQry)) {
                echo "<script>alert('Inserted successfully'); window.location='Department.php';</script>";
                exit();
            }
        }
    }
}

/* ---------- DELETE ---------- */
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_department WHERE department_id=" . (int)$_GET['did'];
    if ($con->query($delQry)) {
        echo "<script>alert('Deleted successfully'); window.location='Department.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Department Management</title>
<style>
.department-container {
    max-width: 1100px;
    margin: 20px auto;
    width: 1000px;
    padding: 0 15px;
    font-family: 'Segoe UI', system-ui, sans-serif;
}
.department-header {
    text-align: center;
    margin-bottom: 25px;
}
.department-header h1 {
    color: #1a365d;
    font-size: 2rem;
    margin-bottom: 8px;
}
.department-header p {
    color: #4a5568;
    font-size: 1.05rem;
}
.department-form-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    padding: 25px;
    margin-bottom: 30px;
}
.department-form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: end;
}
.department-label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 6px;
    flex: 1 0 120px;
}
.department-input {
    width: 670px;
    padding: 11px 14px;
    border: 1px solid #cbd5e0;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.department-input:focus {
    outline: none;
    border-color: #3182ce;
    box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.1);
}
.department-submit-btn {
    background: #3182ce;
    color: white;
    border: none;
    padding: 11px 24px;
    font-size: 1rem;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: background 0.2s;
    margin-left: auto;
}
.department-submit-btn:hover {
    background: #2c5aa0;
}

/* Table Styles */
.department-table-wrapper {
    overflow-x: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    overflow: hidden;
}
.department-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}
.department-table th,
.department-table td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.department-table th {
    background-color: #edf2f7;
    color: #2d3748;
    font-weight: 600;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.department-table tbody tr:hover {
    background-color: #f8fafc;
}
.department-table td {
    color: #4a5568;
    font-size: 1rem;
}
.department-actions-cell {
    display: flex;
    gap: 10px;
    white-space: nowrap;
}
.department-delete-btn {
    padding: 8px 14px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s;
    display: inline-block;
    text-align: center;
    background: #fff5f5;
    color: #e53e3e;
    border: 1px solid #fed7d7;
}
.department-delete-btn:hover {
    background: #fed7d7;
    color: #9b2c2c;
}

/* Responsive */
@media (max-width: 768px) {
    .department-container {
        width: 100%;
        padding: 0 10px;
    }
    .department-form-row {
        flex-direction: column;
        align-items: stretch;
    }
    .department-input {
        width: 100%;
        box-sizing: border-box;
    }
    .department-submit-btn {
        margin-left: 0;
        width: 100%;
    }
    .department-table-wrapper {
        border-radius: 8px;
    }
    .department-table th,
    .department-table td {
        padding: 12px 14px;
        font-size: 0.95rem;
    }
}
</style>
</head>
<body>

<div class="department-container">
  <div class="department-header">
    <h1>Department Management</h1>
    <p>Add or remove medical departments</p>
  </div>

  <!-- Add Department Form -->
  <div class="department-form-card">
    <form method="post" action="">
      <div class="department-form-row">
        <div>
          <div class="department-label">Department Name</div>
          <input required type="text" name="txt_department"
                 pattern="[A-Za-z\s]+"
                 title="Department name must contain only letters and spaces"
                 class="department-input" />
        </div>
        <button type="submit" name="btn_submit" class="department-submit-btn">
          Add Department
        </button>
      </div>
    </form>
  </div>

  <!-- Department Table -->
  <div class="department-table-wrapper">
    <table class="department-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Department Name</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $selQry = "SELECT * FROM tbl_department ORDER BY department_name";
        $result = $con->query($selQry);
        $i = 0;
        if ($result && $result->num_rows > 0) {
            while ($data = $result->fetch_assoc()) {
                $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['department_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td class="department-actions-cell">
            <a href="Department.php?did=<?php echo (int)$data['department_id']; ?>"
               class="department-delete-btn"
               onclick="return confirm('Are you sure you want to delete this department?')">
              Delete
            </a>
          </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
          <td colspan="3" style="text-align: center; padding: 20px; color: #a0aec0;">
            No departments found. Add a new department to get started.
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