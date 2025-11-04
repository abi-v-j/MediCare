<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Accepted Medical Shops</title>
  <style>
    .accepted-container {
      max-width: 1100px;
      width: 1000px;
      margin: 20px auto;
      padding: 0 15px;
      font-family: 'Segoe UI', system-ui, sans-serif
    }

    .accepted-header {
      text-align: center;
      margin-bottom: 25px
    }

    .accepted-header h1 {
      color: #1a365d;
      font-size: 2rem;
      margin-bottom: 8px
    }

    .accepted-header p {
      color: #4a5568;
      font-size: 1.05rem
    }

    .accepted-table-wrapper {
      overflow-x: auto;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
      overflow: hidden
    }

    .accepted-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 600px
    }

    .accepted-table th,
    .accepted-table td {
      padding: 14px 16px;
      text-align: left;
      border-bottom: 1px solid #e2e8f0
    }

    .accepted-table th {
      background: #edf2f7;
      color: #2d3748;
      font-weight: 600;
      font-size: .95rem;
      text-transform: uppercase;
      letter-spacing: .5px
    }

    .accepted-table tbody tr:hover {
      background: #f8fafc
    }

    .accepted-status {
      padding: 4px 10px;
      border-radius: 20px;
      font-size: .85rem;
      font-weight: 600;
      background: #c6f6d5;
      color: #22543d
    }

    @media(max-width:768px) {
      .accepted-container {
        padding: 0 10px
      }

      .accepted-table th,
      .accepted-table td {
        padding: 12px 14px;
        font-size: .95rem
      }
    }
  </style>
</head>

<body>

  <div class="accepted-container">
    <div class="accepted-header">
      <h1>Accepted Medical Shops</h1>
      <p>List of all verified medical-shop accounts</p>
    </div>

    <div class="accepted-table-wrapper">
      <table class="accepted-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Shop Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>District</th>
            <th>Place</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sel = "SELECT m.medicalshop_id,
                     m.medicalshop_name,
                     m.medicalshop_email,
                     m.medicalshop_contact,
                     d.district_name,
                     p.place_name
              FROM tbl_medicalshop m
              JOIN tbl_place p ON p.place_id = m.place_id
              JOIN tbl_district d ON d.district_id = p.district_id
              WHERE m.medicalshop_status = 1
              ORDER BY m.medicalshop_name";
          $res = $con->query($sel);
          $i = 0;
          if ($res && $res->num_rows) {
            while ($row = $res->fetch_assoc()) {
              $i++;
              echo "<tr>
                      <td>{$i}</td>
                      <td>" . htmlspecialchars($row['medicalshop_name']) . "</td>
                      <td>" . htmlspecialchars($row['medicalshop_email']) . "</td>
                      <td>" . htmlspecialchars($row['medicalshop_contact']) . "</td>
                      <td>" . htmlspecialchars($row['district_name']) . "</td>
                      <td>" . htmlspecialchars($row['place_name']) . "</td>
                      <td><span class='accepted-status'>Accepted</span></td>
                    </tr>";
            }
          } else {
            echo '<tr><td colspan="7" style="text-align:center;padding:20px;color:#a0aec0;">No accepted medical shops found.</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</body>

</html>
<?php include("Foot.php"); ?>