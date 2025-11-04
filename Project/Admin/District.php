    <?php
    include("../Assets/connection/connection.php");
    include("Head.php");

    $district = "";
    $eid      = 0;

    /* ----------  INSERT / UPDATE  ---------- */
    if (isset($_POST['btn_submit'])) {
        $district = trim($_POST['txt_district']);
        $eid      = (int)$_POST['txt_eid'];

        if ($district === '') {
            echo "<script>alert('District name cannot be empty');</script>";
        } else {
            // Duplication check: ignore current record if editing
            $dupCheckQry = "SELECT district_id FROM tbl_district WHERE district_name='" . $con->real_escape_string($district) . "'";
            if ($eid !== 0) {
                $dupCheckQry .= " AND district_id != " . $eid;
            }
            $dupResult = $con->query($dupCheckQry);
            if ($dupResult && $dupResult->num_rows > 0) {
                echo "<script>alert('District already exists. Please enter a unique name.');</script>";
            } elseif ($eid === 0) { // new record
                $insQry = "INSERT INTO tbl_district(district_name) VALUES('" . $con->real_escape_string($district) . "')";
                if ($con->query($insQry)) {
                    echo "<script>alert('Inserted successfully'); window.location='district.php';</script>";
                    exit();
                }
            } else { // update
                $upQry = "UPDATE tbl_district SET district_name='" . $con->real_escape_string($district) . "' WHERE district_id=" . $eid;
                if ($con->query($upQry)) {
                    echo "<script>alert('Updated successfully'); window.location='district.php';</script>";
                    exit();
                }
            }
        }
    }

    /* ----------  DELETE  ---------- */
    if (isset($_GET['did'])) {
        $delQry = "DELETE FROM tbl_district WHERE district_id=" . (int)$_GET['did'];
        if ($con->query($delQry)) {
            echo "<script>alert('Deleted successfully'); window.location='district.php';</script>";
            exit();
        }
    }

    /* ----------  EDIT (pre-fill form)  ---------- */
    if (isset($_GET['eid'])) {
        $selEdit = "SELECT * FROM tbl_district WHERE district_id=" . (int)$_GET['eid'];
        $editRes = $con->query($selEdit);
        if ($editRes && $row = $editRes->fetch_assoc()) {
            $district = $row['district_name'];
            $eid      = $row['district_id'];
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>District Management</title>
    <style>
    .district-container {
        max-width: 1100px;
        margin: 20px auto;
        width: 900px;
        padding: 0 15px;
        font-family: 'Segoe UI', system-ui, sans-serif;
    }
    .district-header {
        text-align: center;
        margin-bottom: 25px;
    }
    .district-header h1 {
        color: #1a365d;
        font-size: 2rem;
        margin-bottom: 8px;
    }
    .district-header p {
        color: #4a5568;
        font-size: 1.05rem;
    }
    .district-form-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        padding: 25px;
        margin-bottom: 30px;
    }
    .district-form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: end;
    }
    .district-label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 6px;
        flex: 1 0 120px;
    }
    .district-input {
        width: 670px;
        padding: 11px 14px;
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        font-size: 1rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .district-input:focus {
        outline: none;
        border-color: #3182ce;
        box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.1);
    }
    .district-submit-btn {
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
    .district-submit-btn:hover {
        background: #2c5aa0;
    }

    /* Table Styles */
    .district-table-wrapper {
        overflow-x: auto;
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .district-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }
    .district-table th,
    .district-table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }
    .district-table th {
        background-color: #edf2f7;
        color: #2d3748;
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .district-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .district-table td {
        color: #4a5568;
        font-size: 1rem;
    }
    .district-actions-cell {
        display: flex;
        gap: 10px;
        white-space: nowrap;
    }
    .district-edit-btn,
    .district-delete-btn {
        padding: 8px 14px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s;
        display: inline-block;
        text-align: center;
    }
    .district-edit-btn {
        background: #ebf8ff;
        color: #3182ce;
        border: 1px solid #bee3f8;
    }
    .district-edit-btn:hover {
        background: #bee3f8;
        color: #2a4365;
    }
    .district-delete-btn {
        background: #fff5f5;
        color: #e53e3e;
        border: 1px solid #fed7d7;
    }
    .district-delete-btn:hover {
        background: #fed7d7;
        color: #9b2c2c;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .district-container {
            width: 100%;
            padding: 0 10px;
        }
        .district-form-row {
            flex-direction: column;
            align-items: stretch;
        }
        .district-input {
            width: 100%;
            box-sizing: border-box;
        }
        .district-submit-btn {
            margin-left: 0;
            width: 100%;
        }
        .district-table-wrapper {
            border-radius: 8px;
        }
        .district-table th,
        .district-table td {
            padding: 12px 14px;
            font-size: 0.95rem;
        }
    }
    </style>
    </head>
    <body>

    <div class="district-container">
    <div class="district-header">
        <h1>District Management</h1>
        <p>Add, edit, or remove administrative districts</p>
    </div>

    <!-- Add/Edit Form -->
    <div class="district-form-card">
        <form method="post" action="">
        <div class="district-form-row">
            <div>
            <div class="district-label">District Name</div>
            <input required type="text" name="txt_district" 
                    pattern="[A-Za-z\s]+" 
                    title="District name must contain only letters and spaces"
                    value="<?php echo htmlspecialchars($district, ENT_QUOTES, 'UTF-8'); ?>" 
                    class="district-input" />
            </div>
            <input type="hidden" name="txt_eid" value="<?php echo (int)$eid; ?>" />
            <button type="submit" name="btn_submit" class="district-submit-btn">
            <?php echo $eid ? 'Update District' : 'Add District'; ?>
            </button>
        </div>
        </form>
    </div>

    <!-- District Table -->
    <div class="district-table-wrapper">
        <table class="district-table">
        <thead>
            <tr>
            <th>#</th>
            <th>District Name</th>
            <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $selQry = "SELECT * FROM tbl_district ORDER BY district_name";
            $result = $con->query($selQry);
            $i = 0;
            if ($result && $result->num_rows > 0) {
                while ($data = $result->fetch_assoc()) {
                    $i++;
            ?>
            <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo htmlspecialchars($data['district_name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="district-actions-cell">
                <a href="district.php?eid=<?php echo (int)$data['district_id']; ?>" class="district-edit-btn">Edit</a>
                <a href="district.php?did=<?php echo (int)$data['district_id']; ?>" 
                class="district-delete-btn"
                onclick="return confirm('Are you sure you want to delete this district?')">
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
                No districts found. Add a new district to get started.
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