<?php
include("../Assets/connection/connection.php");
include("Head.php");

/* ---------- HANDLE ACCEPT / REJECT ---------- */
if (isset($_GET["docac"])) {
    $doctorId = (int)$_GET["docac"];
    $upQry = "UPDATE tbl_doctor SET doctor_status=1 WHERE doctor_id=$doctorId";
    if ($con->query($upQry)) {
        echo "<script>alert('Doctor accepted successfully'); window.location='VerifyDoctor.php';</script>";
        exit();
    }
}

if (isset($_GET["docrej"])) {
    $doctorId = (int)$_GET["docrej"];
    $upQry = "UPDATE tbl_doctor SET doctor_status=2 WHERE doctor_id=$doctorId";
    if ($con->query($upQry)) {
        echo "<script>alert('Doctor rejected successfully'); window.location='VerifyDoctor.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Verify Doctors</title>
<style>
.verify-doctor-container {
    max-width: 1100px;
    margin: 20px auto;
    width: 1000px;
    padding: 0 15px;
    font-family: 'Segoe UI', system-ui, sans-serif;
}
.verify-doctor-header {
    text-align: center;
    margin-bottom: 25px;
}
.verify-doctor-header h1 {
    color: #1a365d;
    font-size: 2rem;
    margin-bottom: 8px;
}
.verify-doctor-header p {
    color: #4a5568;
    font-size: 1.05rem;
}

/* Table Styles */
.verify-doctor-table-wrapper {
    overflow-x: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    overflow: hidden;
}
.verify-doctor-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}
.verify-doctor-table th,
.verify-doctor-table td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.verify-doctor-table th {
    background-color: #edf2f7;
    color: #2d3748;
    font-weight: 600;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.verify-doctor-table tbody tr:hover {
    background-color: #f8fafc;
}
.verify-doctor-table td {
    color: #4a5568;
    font-size: 1rem;
}
.verify-doctor-status {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}
.verify-doctor-status-pending {
    background: #fff3cd;
    color: #856404;
}
.verify-doctor-status-accepted {
    background: #d4edda;
    color: #155724;
}
.verify-doctor-status-rejected {
    background: #f8d7da;
    color: #721c24;
}
.verify-doctor-actions-cell {
    display: flex;
    gap: 10px;
    white-space: nowrap;
}
.verify-doctor-accept-btn,
.verify-doctor-reject-btn {
    padding: 8px 14px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s;
    display: inline-block;
    text-align: center;
}
.verify-doctor-accept-btn {
    background: #ebf8ff;
    color: #3182ce;
    border: 1px solid #bee3f8;
}
.verify-doctor-accept-btn:hover {
    background: #bee3f8;
    color: #2a4365;
}
.verify-doctor-reject-btn {
    background: #fff5f5;
    color: #e53e3e;
    border: 1px solid #fed7d7;
}
.verify-doctor-reject-btn:hover {
    background: #fed7d7;
    color: #9b2c2c;
}
.verify-doctor-view-btn {
    background: #f0fff3;
    color: #357a38;
    border: 1px solid #a7f3d0;
    padding: 8px 14px;
    border-radius: 5px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    text-align: center;
    transition: all .2s;
}
.verify-doctor-view-btn:hover {
    background: #a7f3d0;
    color: #003d25;
}

/* Modal Styles */
.doctor-modal {
    position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 9999; background-color: rgba(0,0,0,0.4); display: none; align-items: center; justify-content: center;
}
.doctor-modal-content {
    background: #fff;
    border-radius: 10px;
    padding: 28px 36px;
    box-shadow: 0 6px 32px rgba(40,60,120,0.22);
    min-width: 320px; max-width: 95vw;
    position: relative;
}
.doctor-modal-close {
    position: absolute; top: 14px; right: 24px;
    font-size: 32px; color: #b71c1c;
    cursor: pointer;
}
@media (max-width: 768px) {
    .verify-doctor-container {
        width: 100%;
        padding: 0 10px;
    }
    .verify-doctor-table-wrapper {
        border-radius: 8px;
    }
    .verify-doctor-table th,
    .verify-doctor-table td {
        padding: 12px 14px;
        font-size: 0.95rem;
    }
    .verify-doctor-actions-cell {
        flex-direction: column;
        gap: 8px;
    }
    .doctor-modal-content { padding: 18px 8px; }
    .doctor-modal-close { right: 10px; top: 7px; }
}
</style>
</head>
<body>

<div class="verify-doctor-container">
  <div class="verify-doctor-header">
    <h1>Manage Doctor Verification</h1>
    <p>Review and verify doctor registrations</p>
  </div>

  <!-- Doctor Table -->
  <div class="verify-doctor-table-wrapper">
    <table class="verify-doctor-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Doctor</th>
          <th>Email</th>
          <th>Department</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $selQry = "SELECT o.doctor_id, o.doctor_name, o.doctor_email, o.doctor_status, o.doctor_photo, o.doctor_proof, d.department_name
                   FROM tbl_doctor o
                   INNER JOIN tbl_department d ON o.department_id = d.department_id
                   ORDER BY o.doctor_id DESC";
        $result = $con->query($selQry);
        $i = 0;
        if ($result && $result->num_rows > 0) {
            while ($data = $result->fetch_assoc()) {
                $i++;
                // Status
                $statusClass = '';
                $statusText = '';
                if ($data['doctor_status'] == 1) {
                    $statusClass = 'verify-doctor-status-accepted';
                    $statusText = 'Accepted';
                } elseif ($data['doctor_status'] == 2) {
                    $statusClass = 'verify-doctor-status-rejected';
                    $statusText = 'Rejected';
                } else {
                    $statusClass = 'verify-doctor-status-pending';
                    $statusText = 'Pending';
                }

                // Corrected image path handling
                 $photoSrc = !empty($data['doctor_photo']) ? "../Assets/Files/Doctor/Photo/" . htmlspecialchars($data['doctor_photo'], ENT_QUOTES, 'UTF-8') : "";
                 $proofSrc = !empty($data['doctor_proof']) ? "../Assets/Files/Doctor/Proof/" . htmlspecialchars($data['doctor_proof'], ENT_QUOTES, 'UTF-8') : "";

        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['doctor_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($data['doctor_email'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($data['department_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><span class="verify-doctor-status <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
          <td class="verify-doctor-actions-cell">
            <?php if ($data['doctor_status'] != 1): ?>
              <a href="VerifyDoctor.php?docac=<?php echo (int)$data['doctor_id']; ?>"
                 class="verify-doctor-accept-btn"
                 onclick="return confirm('Accept this doctor?')">
                Accept
              </a>
            <?php endif; ?>
            <?php if ($data['doctor_status'] != 2): ?>
              <a href="VerifyDoctor.php?docrej=<?php echo (int)$data['doctor_id']; ?>"
                 class="verify-doctor-reject-btn"
                 onclick="return confirm('Reject this doctor?')">
                Reject
              </a>
            <?php endif; ?>
            <button 
              class="verify-doctor-view-btn"
              data-id="<?php echo (int)$data['doctor_id']; ?>"
              data-name="<?php echo htmlspecialchars($data['doctor_name'], ENT_QUOTES, 'UTF-8'); ?>"
              data-email="<?php echo htmlspecialchars($data['doctor_email'], ENT_QUOTES, 'UTF-8'); ?>"
              data-department="<?php echo htmlspecialchars($data['department_name'], ENT_QUOTES, 'UTF-8'); ?>"
              data-photo="<?php echo $photoSrc; ?>"
              data-proof="<?php echo $proofSrc; ?>"
              onclick="openDoctorModal(this)">
              View More
            </button>
          </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
          <td colspan="6" style="text-align: center; padding: 20px; color: #a0aec0;">
            No doctors found for verification.
          </td>
        </tr>
        <?php
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Doctor Modal -->
<div id="doctorModal" class="doctor-modal">
  <div class="doctor-modal-content">
    <span class="doctor-modal-close" onclick="closeDoctorModal()">&times;</span>
    <h2 id="modalDoctorName">Doctor Details</h2>
    <p><strong>Name:</strong> <span id="modalName"></span></p>
    <p><strong>Email:</strong> <span id="modalEmail"></span></p>
    <p><strong>Department:</strong> <span id="modalDepartment"></span></p>
   <div>
  <strong>Photo:</strong><br>
  <a id="modalPhotoLink" href="#" target="_blank">
    <img id="modalPhoto" src="" alt="Doctor Photo" style="max-width:225px;max-height:225px;border-radius:8px;border:1px solid #eee;">
  </a>
</div>
<div style="margin-top:12px">
  <strong>Proof:</strong><br>
  <a id="modalProofLink" href="#" target="_blank">
    <img id="modalProof" src="" alt="Doctor Proof" style="max-width:325px;max-height:225px;border-radius:8px;border:1px solid #eee;">
  </a>
</div>

  </div>
</div>

<script>
function openDoctorModal(btn) {
  document.getElementById('modalDoctorName').textContent = "Details of " + btn.dataset.name;
  document.getElementById('modalName').textContent = btn.dataset.name;
  document.getElementById('modalEmail').textContent = btn.dataset.email;
  document.getElementById('modalDepartment').textContent = btn.dataset.department;

  // Handle photo
  var photo = btn.dataset.photo;
  var photoPlaceholder = "https://via.placeholder.com/225?text=No+Photo";
  document.getElementById('modalPhoto').src = photo || photoPlaceholder;
  document.getElementById('modalPhotoLink').href = photo || photoPlaceholder;

  // Handle proof
  var proof = btn.dataset.proof;
  var proofPlaceholder = "https://via.placeholder.com/325x225?text=No+Proof";
  document.getElementById('modalProof').src = proof || proofPlaceholder;
  document.getElementById('modalProofLink').href = proof || proofPlaceholder;

  document.getElementById('doctorModal').style.display = 'flex';
}

function closeDoctorModal() {
  document.getElementById('doctorModal').style.display = 'none';
}

window.onclick = function(event) {
  var modal = document.getElementById('doctorModal');
  if (event.target === modal) modal.style.display = 'none';
};
</script>


<?php include("Foot.php"); ?>