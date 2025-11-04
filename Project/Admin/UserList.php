<?php
include("../Assets/connection/connection.php");
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Management</title>
<style>
/* === EXACTLY MATCHING YOUR DOCTORS LIST THEME === */
.userListContainer {
  max-width: 1100px;
  margin: 48px auto 32px auto;
  padding: 0 16px;
  font-family: 'Segoe UI', Arial, sans-serif;
}
.userListHeading {
  font-size: 2.2rem;
  font-weight: 600;
  letter-spacing: 1px;
  color: #23395d;
  margin-bottom: 36px;
  text-align: left;
}
.userListGrid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 28px;
}
.userCard {
  background: #f7fbfe;
  border-radius: 18px;
  box-shadow: 0 4px 18px rgba(34,57,93,0.09), 0 1.5px 6px rgba(34,57,93,0.08);
  padding: 22px 18px 22px 18px;
  display: flex;
  flex-direction: column;
  transition: box-shadow .14s;
}
.userCard:hover {
  box-shadow: 0 8px 32px rgba(34,57,93,0.17);
}
.userCardRow {
  display: flex;
  align-items: flex-start;
  margin-bottom: 16px;
  gap: 14px;
}
.userPhoto {
  border-radius: 8px;
  object-fit: cover;
  width: 72px;
  height: 72px;
  background: #e3e8ee;
  border: 1.5px solid #d3dae3;
  flex-shrink: 0;
}
.userCardDetails {
  flex: 1;
  font-size: 1.04rem;
  color: #253041;
  display: flex;
  flex-direction: column;
  gap: 7px;
}
.userCardDetails div {
  line-height: 1.4;
}
</style>
</head>
<body>

<div class="userListContainer">
  <div class="userListHeading">User Management</div>
  
  <div class="userListGrid">
    <?php
    $selQry = "select * from tbl_user";
    $result = $con->query($selQry);
    $i = 0;
    while ($data = $result->fetch_assoc()) {
        $i++;
    ?>
    <div class="userCard">
      <div class="userCardRow">
        <img src="../Assets/Files/UserPhotos/<?php echo htmlspecialchars($data['user_photo']); ?>" 
             class="userPhoto" alt="User photo" onerror="this.src='../Assets/Files/UserPhotos/default.png'" />
        <div class="userCardDetails">
          <div><b>#<?php echo $i; ?></b> <?php echo htmlspecialchars($data['user_name']); ?></div>
          <div><strong>Email:</strong> <?php echo htmlspecialchars($data['user_email']); ?></div>
          <div><strong>Contact:</strong> <?php echo htmlspecialchars($data['user_contact']); ?></div>
          <div><strong>Address:</strong> <?php echo htmlspecialchars($data['user_address']); ?></div>
          <div><strong>Gender:</strong> <?php echo htmlspecialchars(ucfirst($data['user_gender'])); ?></div>
          <div><strong>DOB:</strong> <?php echo htmlspecialchars($data['user_dob']); ?></div>
          <div><strong>Password:</strong> <span style="color:#e74c3c; font-weight:bold">••••••••</span></div>
        </div>
      </div>
    </div>
    <?php
    }
    ?>
  </div>
</div>

</body>
</html>
<?php include("Foot.php"); ?>