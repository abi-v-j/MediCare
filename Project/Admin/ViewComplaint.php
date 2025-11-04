<?php
include("../Assets/connection/connection.php");
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Complaint Management</title>
<style>
/* === EXACTLY MATCHING YOUR ADMIN THEME === */
.complaintContainer {
  max-width: 1100px;
  margin: 32px auto;
  padding: 0 16px;
  font-family: 'Segoe UI', Arial, sans-serif;
}
.complaintSection {
  margin-bottom: 48px;
}
.complaintHeading {
  font-size: 2.0rem;
  font-weight: 600;
  letter-spacing: 1px;
  color: #23395d;
  margin-bottom: 28px;
  padding-bottom: 12px;
  border-bottom: 2px solid #e9ecef;
}
.complaintGrid {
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
  font-size: 1.15rem;
}
.complaintContent {
  white-space: pre-wrap;
  line-height: 1.5;
  background: #fff;
  padding: 12px;
  border-radius: 8px;
  border: 1px solid #e9ecef;
}
.complaintReplay {
  white-space: pre-wrap;
  line-height: 1.5;
  background: #e8f5e9;
  padding: 12px;
  border-radius: 8px;
  border: 1px solid #c8e6c9;
  color: #2e7d32;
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
  .complaintCardAction {
    justify-content: center;
  }
}
</style>
</head>
<body>

<div class="complaintContainer">
  
  <!-- Pending Complaints -->
  <div class="complaintSection">
    <div class="complaintHeading">Pending Complaints</div>
    <div class="complaintGrid">
      <?php
      $i = 0;
      $select = "SELECT * FROM tbl_complaint c 
                 INNER JOIN tbl_user u ON c.user_id = u.user_id 
                 WHERE complaint_status = 0";
      $res = $con->query($select);
      if ($res && $res->num_rows > 0) {
        while ($data = $res->fetch_assoc()) {
          $i++;
      ?>
      <div class="complaintCard">
        <div class="complaintCardDetails">
          <div class="complaintSubject">#<?php echo $i; ?> <?php echo htmlspecialchars($data["complaint_title"] ?? $data["complaint_subject"]); ?></div>
          <div><strong>User:</strong> <?php echo htmlspecialchars($data["user_name"]); ?></div>
          <div><strong>Complaint:</strong></div>
          <div class="complaintDetails"><?php echo htmlspecialchars($data["complaint_details"]); ?></div>
        </div>
        <div class="complaintCardAction">
          <a href="Replay.php?cid=<?php echo $data["complaint_id"]; ?>" 
             class="complaintReplyBtn">Reply</a>
        </div>
      </div>
      <?php
        }
      } else {
        echo '<div style="grid-column: 1 / -1; text-align: center; color: #6c757d;">No pending complaints</div>';
      }
      ?>
    </div>
  </div>

  <!-- Replied Complaints -->
  <div class="complaintSection">
    <div class="complaintHeading">Replied Complaints</div>
    <div class="complaintGrid">
      <?php
      $i = 0;
      $select = "SELECT * FROM tbl_complaint c 
                 INNER JOIN tbl_user u ON c.user_id = u.user_id 
                 WHERE complaint_status = 1";
      $res = $con->query($select);
      if ($res && $res->num_rows > 0) {
        while ($data = $res->fetch_assoc()) {
          $i++;
      ?>
      <div class="complaintCard">
        <div class="complaintCardDetails">
          <div class="complaintSubject">#<?php echo $i; ?> <?php echo htmlspecialchars($data["complaint_subject"]); ?></div>
          <div><strong>User:</strong> <?php echo htmlspecialchars($data["user_name"]); ?></div>
          <div><strong>Complaint:</strong></div>
          <div class="complaintDetails"><?php echo htmlspecialchars($data["complaint_details"]); ?></div>
          <div><strong>Reply:</strong></div>
          <div class="complaintReply"><?php echo htmlspecialchars($data["complaint_reply"]); ?></div>
        </div>
      </div>
      <?php
        }
      } else {
        echo '<div style="grid-column: 1 / -1; text-align: center; color: #6c757d;">No replied complaints</div>';
      }
      ?>
    </div>
  </div>

</div>

</body>
</html>
<?php include("Foot.php"); ?>