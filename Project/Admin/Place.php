<?php
include("../Assets/connection/connection.php");
include("Head.php");

$placename = "";
$placeid   = 0;
$eid       = 0;
$district  = 0;

/* ----------  INSERT / UPDATE  ---------- */
if (isset($_POST['btn_submit'])) {
    $district = (int)$_POST['sel_district'];
    $place    = trim($_POST['txt_place']);
    $eid      = (int)$_POST['txt_eid'];

    if ($place === '' || $district === 0) {
        echo "<script>alert('All fields required');</script>";
    } else {
        // Duplication check: same place name in same district
        $escapedPlace = $con->real_escape_string($place);
        $dupCheckQry = "SELECT place_id FROM tbl_place WHERE place_name='$escapedPlace' AND district_id=$district";
        if ($eid !== 0) {
            $dupCheckQry .= " AND place_id != $eid";
        }
        $dupResult = $con->query($dupCheckQry);
        if ($dupResult && $dupResult->num_rows > 0) {
            echo "<script>alert('This place already exists in the selected district.');</script>";
        } elseif ($eid === 0) { // NEW
            $insQry = "INSERT INTO tbl_place(place_name, district_id) VALUES('$escapedPlace', $district)";
            if ($con->query($insQry)) {
                echo "<script>alert('Inserted successfully'); window.location='place.php';</script>";
                exit();
            }
        } else { // UPDATE
            $upQry = "UPDATE tbl_place SET place_name='$escapedPlace', district_id=$district WHERE place_id=$eid";
            if ($con->query($upQry)) {
                echo "<script>alert('Updated successfully'); window.location='place.php';</script>";
                exit();
            }
        }
    }
}

/* ----------  DELETE  ---------- */
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_place WHERE place_id=" . (int)$_GET['did'];
    if ($con->query($delQry)) {
        echo "<script>alert('Deleted successfully'); window.location='place.php';</script>";
        exit();
    }
}

/* ----------  EDIT (pre-fill form)  ---------- */
if (isset($_GET['eid'])) {
    $selEdit = "SELECT * FROM tbl_place WHERE place_id=" . (int)$_GET['eid'];
    $resEdit = $con->query($selEdit);
    if ($resEdit && $row = $resEdit->fetch_assoc()) {
        $placename = $row['place_name'];
        $placeid   = $row['place_id'];
        $district  = $row['district_id'];
        $eid       = $placeid;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Place Management</title>
<style>
.place-container {
    max-width: 1100px;
    margin: 20px auto;
    width: 900px;
    padding: 0 15px;
    font-family: 'Segoe UI', system-ui, sans-serif;
}
.place-header {
    text-align: center;
    margin-bottom: 25px;
}
.place-header h1 {
    color: #1a365d;
    font-size: 2rem;
    margin-bottom: 8px;
}
.place-header p {
    color: #4a5568;
    font-size: 1.05rem;
}
.place-form-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    padding: 25px;
    margin-bottom: 30px;
}
.place-form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: end;
}
.place-label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 6px;
    flex: 1 0 120px;
}
.place-input,
.place-select {
    width: 670px;
    padding: 11px 14px;
    border: 1px solid #cbd5e0;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.2s, box-shadow 0.2s;
    background: white;
    color: #2d3748;
}
.place-input:focus,
.place-select:focus {
    outline: none;
    border-color: #3182ce;
    box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.1);
}
.place-submit-btn {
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
.place-submit-btn:hover {
    background: #2c5aa0;
}

/* Table Styles */
.place-table-wrapper {
    overflow-x: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    overflow: hidden;
}
.place-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}
.place-table th,
.place-table td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.place-table th {
    background-color: #edf2f7;
    color: #2d3748;
    font-weight: 600;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.place-table tbody tr:hover {
    background-color: #f8fafc;
}
.place-table td {
    color: #4a5568;
    font-size: 1rem;
}
.place-actions-cell {
    display: flex;
    gap: 10px;
    white-space: nowrap;
}
.place-edit-btn,
.place-delete-btn {
    padding: 8px 14px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s;
    display: inline-block;
    text-align: center;
}
.place-edit-btn {
    background: #ebf8ff;
    color: #3182ce;
    border: 1px solid #bee3f8;
}
.place-edit-btn:hover {
    background: #bee3f8;
    color: #2a4365;
}
.place-delete-btn {
    background: #fff5f5;
    color: #e53e3e;
    border: 1px solid #fed7d7;
}
.place-delete-btn:hover {
    background: #fed7d7;
    color: #9b2c2c;
}

/* Responsive */
@media (max-width: 768px) {
    .place-container {
        width: 100%;
        padding: 0 10px;
    }
    .place-form-row {
        flex-direction: column;
        align-items: stretch;
    }
    .place-input,
    .place-select {
        width: 100%;
        box-sizing: border-box;
    }
    .place-submit-btn {
        margin-left: 0;
        width: 100%;
    }
    .place-table-wrapper {
        border-radius: 8px;
    }
    .place-table th,
    .place-table td {
        padding: 12px 14px;
        font-size: 0.95rem;
    }
}
</style>
</head>
<body>

<div class="place-container">
  <div class="place-header">
    <h1>Place Management</h1>
    <p>Add, edit, or remove places within districts</p>
  </div>

  <!-- Add/Edit Form -->
  <div class="place-form-card">
    <form method="post" action="">
      <div class="place-form-row">
        <div>
          <div class="place-label">District</div>
          <select required name="sel_district" class="place-select">
            <option value="">-- Select District --</option>
            <?php
            $selDist = "SELECT * FROM tbl_district ORDER BY district_name";
            $resDist = $con->query($selDist);
            while ($d = $resDist->fetch_assoc()) {
                $selected = ($d['district_id'] == $district) ? 'selected' : '';
                echo "<option value='" . (int)$d['district_id'] . "' $selected>" . htmlspecialchars($d['district_name'], ENT_QUOTES, 'UTF-8') . "</option>";
            }
            ?>
          </select>
        </div>
      </div>
      <div class="place-form-row">
        <div>
          <div class="place-label">Place Name</div>
          <input required type="text" name="txt_place"
                 pattern="[A-Za-z\s]+"
                 title="Place name must contain only letters and spaces"
                 value="<?php echo htmlspecialchars($placename, ENT_QUOTES, 'UTF-8'); ?>"
                 class="place-input" />
        </div>
        <input type="hidden" name="txt_eid" value="<?php echo (int)$eid; ?>" />
        <button type="submit" name="btn_submit" class="place-submit-btn">
          <?php echo $eid ? 'Update Place' : 'Add Place'; ?>
        </button>
      </div>
    </form>
  </div>

  <!-- Place Table -->
  <div class="place-table-wrapper">
    <table class="place-table">
      <thead>
        <tr>
          <th>#</th>
          <th>District</th>
          <th>Place Name</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $selQry = "SELECT p.place_id, p.place_name, d.district_name
                   FROM tbl_place p
                   INNER JOIN tbl_district d ON p.district_id = d.district_id
                   ORDER BY d.district_name, p.place_name";
        $result = $con->query($selQry);
        $i = 0;
        if ($result && $result->num_rows > 0) {
            while ($data = $result->fetch_assoc()) {
                $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['district_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($data['place_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td class="place-actions-cell">
            <a href="place.php?eid=<?php echo (int)$data['place_id']; ?>" class="place-edit-btn">Edit</a>
            <a href="place.php?did=<?php echo (int)$data['place_id']; ?>"
               class="place-delete-btn"
               onclick="return confirm('Are you sure you want to delete this place?')">
              Delete
            </a>
          </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
          <td colspan="4" style="text-align: center; padding: 20px; color: #a0aec0;">
            No places found. Add a new place to get started.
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