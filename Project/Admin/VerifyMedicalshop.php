<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

/* ---------- ACCEPT / REJECT LOGIC ---------- */
if (isset($_GET['medac'])) {
    $id = (int)$_GET['medac'];
    $con->query("UPDATE tbl_medicalshop SET medicalshop_status = 1 WHERE medicalshop_id = $id");
    echo "<script>alert('Medical Shop Accepted'); location='VerifyMedicalshop.php';</script>";
    exit();
}
if (isset($_GET['medrej'])) {
    $id = (int)$_GET['medrej'];
    $con->query("UPDATE tbl_medicalshop SET medicalshop_status = 2 WHERE medicalshop_id = $id");
    echo "<script>alert('Medical Shop Rejected'); location='VerifyMedicalshop.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Manage Medical Shops</title>
<style>
.medicalshop-container {
    max-width: 1100px;
    margin: 20px auto;
    width: 1200px;
    padding: 0 15px;
    font-family: 'Segoe UI', system-ui, sans-serif;
}
.medicalshop-header {
    text-align: center;
    margin-bottom: 25px;
}
.medicalshop-header h1 {
    color: #1a365d;
    font-size: 2rem;
    margin-bottom: 8px;
}
.medicalshop-header p {
    color: #4a5568;
    font-size: 1.05rem;
}

/* Table Styles */
.medicalshop-table-wrapper {
    overflow-x: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    overflow: hidden;
}
.medicalshop-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}
.medicalshop-table th,
.medicalshop-table td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.medicalshop-table th {
    background-color: #edf2f7;
    color: #2d3748;
    font-weight: 600;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.medicalshop-table tbody tr:hover {
    background-color: #f8fafc;
}
.medicalshop-table td {
    color: #4a5568;
    font-size: 1rem;
}
.medicalshop-status {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    background: #fff3cd;
    color: #856404;
}
.medicalshop-actions-cell {
    display: flex;
    gap: 10px;
    white-space: nowrap;
}
.medicalshop-accept-btn,
.medicalshop-reject-btn,
.medicalshop-view-btn {
    padding: 8px 14px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s;
    display: inline-block;
    text-align: center;
}
.medicalshop-accept-btn {
    background: #ebf8ff;
    color: #3182ce;
    border: 1px solid #bee3f8;
}
.medicalshop-accept-btn:hover {
    background: #bee3f8;
    color: #2a4365;
}
.medicalshop-reject-btn {
    background: #fff5f5;
    color: #e53e3e;
    border: 1px solid #fed7d7;
}
.medicalshop-reject-btn:hover {
    background: #fed7d7;
    color: #9b2c2c;
}
.medicalshop-view-btn {
    background: #f0fff3;
    color: #357a38;
    border: 1px solid #a7f3d0;
}
.medicalshop-view-btn:hover {
    background: #a7f3d0;
    color: #003d25;
}

/* Modal Styles */
.medicalshop-modal {
    position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
    background: rgba(0,0,0,0.4);
    display: none; justify-content: center; align-items: center;
    z-index: 9999;
}
.medicalshop-modal-content {
    background: #fff; padding: 30px; border-radius: 10px;
    box-shadow: 0 6px 32px rgba(40,60,120,0.22);
    max-width: 600px; width: 90%; position: relative;
}
.medicalshop-modal-close {
    position: absolute; top: 10px; right: 20px;
    font-size: 32px; color: #b71c1c; cursor: pointer;
}
.medicalshop-modal img {
    border-radius: 8px; border: 1px solid #eee;
    max-width: 100%; height: auto;
}
@media (max-width: 768px) {
    .medicalshop-actions-cell { flex-direction: column; }
}
</style>
</head>
<body>

<div class="medicalshop-container">
  <div class="medicalshop-header">
    <h1>Manage Medical Shops</h1>
    <p>Review and verify pending medical shop registrations</p>
  </div>

  <div class="medicalshop-table-wrapper">
    <table class="medicalshop-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Shop Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>District</th>
          <th>Place</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $selQry = "SELECT m.*, d.district_name, p.place_name
                   FROM tbl_medicalshop m
                   INNER JOIN tbl_place p ON p.place_id = m.place_id
                   INNER JOIN tbl_district d ON d.district_id = p.district_id
                   ORDER BY m.medicalshop_id DESC";
        $result = $con->query($selQry);
        $i = 0;
        if ($result && $result->num_rows > 0) {
            while ($data = $result->fetch_assoc()) {
                $i++;

                $photoSrc = !empty($data['medicalshop_photo']) ? "../Assets/Files/Medicalshop/Photo/" . htmlspecialchars($data['medicalshop_photo'], ENT_QUOTES, 'UTF-8') : "";
                $proofSrc = !empty($data['medicalshop_proof']) ? "../Assets/Files/Medicalshop/Proof/" . htmlspecialchars($data['medicalshop_proof'], ENT_QUOTES, 'UTF-8') : "";
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['medicalshop_name']); ?></td>
          <td><?php echo htmlspecialchars($data['medicalshop_email']); ?></td>
          <td><?php echo htmlspecialchars($data['medicalshop_contact']); ?></td>
          <td><?php echo htmlspecialchars($data['district_name']); ?></td>
          <td><?php echo htmlspecialchars($data['place_name']); ?></td>
          <td><span class="medicalshop-status">
              <?php
                if ($data['medicalshop_status'] == 1) echo "Accepted";
                elseif ($data['medicalshop_status'] == 2) echo "Rejected";
                else echo "Pending";
              ?>
          </span></td>
          <td class="medicalshop-actions-cell">
            <?php if ($data['medicalshop_status'] != 1): ?>
              <a href="VerifyMedicalshop.php?medac=<?php echo $data['medicalshop_id']; ?>" class="medicalshop-accept-btn" onclick="return confirm('Accept this shop?')">Accept</a>
            <?php endif; ?>
            <?php if ($data['medicalshop_status'] != 2): ?>
              <a href="VerifyMedicalshop.php?medrej=<?php echo $data['medicalshop_id']; ?>" class="medicalshop-reject-btn" onclick="return confirm('Reject this shop?')">Reject</a>
            <?php endif; ?>
            <button class="medicalshop-view-btn"
              data-name="<?php echo htmlspecialchars($data['medicalshop_name']); ?>"
              data-email="<?php echo htmlspecialchars($data['medicalshop_email']); ?>"
              data-contact="<?php echo htmlspecialchars($data['medicalshop_contact']); ?>"
              data-address="<?php echo htmlspecialchars($data['medicalshop_address']); ?>"
              data-district="<?php echo htmlspecialchars($data['district_name']); ?>"
              data-place="<?php echo htmlspecialchars($data['place_name']); ?>"
              data-photo="<?php echo $photoSrc; ?>"
              data-proof="<?php echo $proofSrc; ?>"
              onclick="openMedicalshopModal(this)">
              View More
            </button>
          </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr><td colspan="8" style="text-align:center; padding:20px; color:#a0aec0;">No medical shops found.</td></tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="medicalshopModal" class="medicalshop-modal">
  <div class="medicalshop-modal-content">
    <span class="medicalshop-modal-close" onclick="closeMedicalshopModal()">&times;</span>
    <h2 id="modalShopName">Medical Shop Details</h2>
    <p><strong>Email:</strong> <span id="modalEmail"></span></p>
    <p><strong>Contact:</strong> <span id="modalContact"></span></p>
    <p><strong>District:</strong> <span id="modalDistrict"></span></p>
    <p><strong>Place:</strong> <span id="modalPlace"></span></p>
    <p><strong>Address:</strong> <span id="modalAddress"></span></p>
    <div>
      <strong>Photo:</strong><br>
      <a id="modalPhotoLink" href="#" target="_blank">
        <img id="modalPhoto" src="" alt="Shop Photo" style="max-width:250px;">
      </a>
    </div>
    <div style="margin-top:12px">
      <strong>Proof:</strong><br>
      <a id="modalProofLink" href="#" target="_blank">
        <img id="modalProof" src="" alt="Shop Proof" style="max-width:350px;">
      </a>
    </div>
  </div>
</div>

<script>
function openMedicalshopModal(btn) {
  document.getElementById('modalShopName').textContent = "Details of " + btn.dataset.name;
  document.getElementById('modalEmail').textContent = btn.dataset.email;
  document.getElementById('modalContact').textContent = btn.dataset.contact;
  document.getElementById('modalAddress').textContent = btn.dataset.address;
  document.getElementById('modalDistrict').textContent = btn.dataset.district;
  document.getElementById('modalPlace').textContent = btn.dataset.place;

  var photo = btn.dataset.photo || "https://via.placeholder.com/250?text=No+Photo";
  var proof = btn.dataset.proof || "https://via.placeholder.com/350x250?text=No+Proof";

  document.getElementById('modalPhoto').src = photo;
  document.getElementById('modalProof').src = proof;
  document.getElementById('modalPhotoLink').href = photo;
  document.getElementById('modalProofLink').href = proof;

  document.getElementById('medicalshopModal').style.display = 'flex';
}

function closeMedicalshopModal() {
  document.getElementById('medicalshopModal').style.display = 'none';
}

window.onclick = function(event) {
  var modal = document.getElementById('medicalshopModal');
  if (event.target === modal) modal.style.display = 'none';
};
</script>

<?php include("Foot.php"); ?>
