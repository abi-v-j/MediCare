<?php
include("../Assets/connection/connection.php");
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Complaints Management</title>
<style>
/* === EXACTLY MATCHING YOUR DOCTORS LIST THEME === */
.complaintsContainer {
  max-width: 1100px;
  margin: 48px auto 32px auto;
  padding: 0 16px;
  font-family: 'Segoe UI', Arial, sans-serif;
}
.complaintsHeading {
  font-size: 2.2rem;
  font-weight: 600;
  letter-spacing: 1px;
  color: #23395d;
  margin-bottom: 36px;
  text-align: left;
}
.complaintsGrid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 28px;
}
.complaintCard {
  background: #f7fbfe;
  border-radius: 18px;
  box-shadow: 0 4px 18px rgba(34,57,93,0.09), 0 1.5px 6px rgba(34,57,93,0.08);
  padding: 22px;
  display: flex;
  flex-direction: column;
  transition: box-shadow 0.14s;
}
.complaintCard:hover {
  box-shadow: 0 8px 32px rgba(34,57,93,0.17);
}
.complaintCardRow {
  display: flex;
  align-items: flex-start;
  gap: 16px;
}
.complaintIcon {
  width: 60px;
  height: 60px;
  background: #e3e8ee;
  border: 1.5px solid #d3dae3;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #4361ee;
  font-size: 24px;
  font-weight: bold;
  flex-shrink: 0;
}
.complaintCardDetails {
  flex: 1;
  font-size: 1.04rem;
  color: #253041;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.complaintSubject {
  font-weight: 600;
  color: #23395d;
  font-size: 1.1rem;
}
.complaintText {
  white-space: pre-wrap;
  line-height: 1.5;
}
.complaintCardAction {
  display: flex;
  gap: 17px;
  margin-top: 16px;
  justify-content: flex-end;
}
.complaintReplyBtn {
  padding: 7px 24px;
  border-radius: 7px;
  font-weight: 500;
  outline: none;
  border: none;
  text-decoration: none;
  transition: background 0.16s;
  font-size: 1rem;
  cursor: pointer;
  background: #4361ee;
  color: #fff;
}
.complaintReplyBtn:hover {
  background: #304ac9;
}

/* Responsive */
@media (max-width: 600px) {
  .complaintCardRow {
    flex-direction: column;
    align-items: flex-start;
  }
  .complaintIcon {
    margin-bottom: 12px;
  }
}
</style>
</head>
<body>

<div class="complaintsContainer">
  <div class="complaintsHeading">User Complaints</div>
  
  <div class="complaintsGrid">
    <?php
    $selQry = "select * from tbl_complaint c inner join tbl_user u on c.user_id=u.user_id";
    $result = $con->query($selQry);
    $i = 0;
    while ($data = $result->fetch_assoc()) {
        $i++;
    ?>
    <div class="complaintCard">
      <div class="complaintCardRow">
        <div class="complaintIcon">C<?php echo $i; ?></div>
        <div class="complaintCardDetails">
          <div class="complaintSubject">#<?php echo $i; ?> <?php echo htmlspecialchars($data['complaint_subject']); ?></div>
          <div><strong>User:</strong> <?php echo htmlspecialchars($data['user_name']); ?></div>
          <div><strong>Contact:</strong> <?php echo htmlspecialchars($data['user_contact']); ?></div>
          <div class="complaintText"><?php echo htmlspecialchars($data['complaint_details']); ?></div>
        </div>
      </div>
      
      <div class="complaintCardAction">
        <a href="Replynow.php?comId=<?php echo $data["complaint_id"]; ?>" 
           class="complaintReplyBtn">Reply</a>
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