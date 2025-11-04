<?php
include("../Assets/connection/connection.php");
include("Head.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Medicalshop List</title>
<style>
/* Styles scoped to medicalshop list page */

.medicalshop-page {
  min-height: 100vh;
  background-color: #f8fafc;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  padding: 3rem 1rem;
  box-sizing: border-box;
  display: flex;
  justify-content: center;
  align-items: flex-start;
}

.medicalshop-container {
  width: 100%;
  max-width: 1000px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 10px 18px rgba(0,0,0,0.12);
  padding: 2.5rem 3rem;
  box-sizing: border-box;
}

.medicalshop-title {
  font-size: 2rem;
  font-weight: 700;
  color: #222831;
  margin-bottom: 2rem;
  text-align: center;
}

.medicalshop-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 1rem;
  color: #222831;
}

.medicalshop-table th,
.medicalshop-table td {
  border: 1px solid #ddd;
  padding: 0.75rem 1rem;
  text-align: left;
  vertical-align: middle;
}

.medicalshop-table th {
  background-color: #00adb5;
  color: #fff;
  font-weight: 600;
}

.medicalshop-table tbody tr:nth-child(even) {
  background-color: #f1f6f9;
}

.medicalshop-photo-img {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .medicalshop-table th,
  .medicalshop-table td {
    padding: 0.5rem 0.75rem;
    font-size: 0.9rem;
  }
  .medicalshop-photo-img {
    width: 70px;
    height: 70px;
  }
}

@media (max-width: 480px) {
  .medicalshop-container {
    padding: 1.5rem 1rem;
  }
  .medicalshop-title {
    font-size: 1.5rem;
  }
}
</style>
</head>
<body>
<div class="medicalshop-page">
  <div class="medicalshop-container">
    <h1 class="medicalshop-title">Medicalshop List</h1>
    <form id="form1" name="form1" method="post" action="">
      <table class="medicalshop-table" aria-label="Medicalshop list">
        <thead>
          <tr>
            <th>SNO</th>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Photo</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $selQry="select * from tbl_medicalshop";
          $result=$con->query($selQry);
          $i=0;
          while($data=$result->fetch_assoc())
          {
            $i++;
          ?>
          <tr>
            <td><?php echo $i ?></td>
            <td><?php echo htmlspecialchars($data['medicalshop_name']) ?></td>
            <td><?php echo htmlspecialchars($data['medicalshop_email']) ?></td>
            <td><?php echo htmlspecialchars($data['medicalshop_contact']) ?></td>
            <td><?php echo htmlspecialchars($data['medicalshop_address']) ?></td>
            <td>
              <img src="../Assets/Files/UserPhotos/<?php echo htmlspecialchars($data['medicalshop_photo']) ?>" alt="Photo of <?php echo htmlspecialchars($data['medicalshop_name']) ?>" class="medicalshop-photo-img" />
            </td>
            <td>
              <!-- Placeholder for action buttons/links if needed -->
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
