<?php
include("../Assets/connection/connection.php");
include("Head.php");
session_start();

// Validate and sanitize complaint ID
$comId = isset($_GET['comId']) ? (int)$_GET['comId'] : 0;

if ($comId <= 0) {
    die("<script>alert('Invalid complaint ID'); window.location='UserComplaint.php';</script>");
}

// Fetch complaint data
$selQry = "SELECT c.*, u.user_name, u.user_email 
           FROM tbl_complaint c 
           INNER JOIN tbl_user u ON c.user_id = u.user_id 
           WHERE c.complaint_id = $comId";
$result = $con->query($selQry);

if (!$result || $result->num_rows === 0) {
    die("<script>alert('Complaint not found'); window.location='UserComplaint.php';</script>");
}

$data = $result->fetch_assoc();
$_SESSION['complaint_id'] = $comId; // Store for update

/* ---------- HANDLE REPLY SUBMISSION ---------- */
if (isset($_POST['btn_submit'])) {
    $reply = trim($_POST['txt_reply']);
    
    if ($reply === '') {
        echo "<script>alert('Please enter a reply');</script>";
    } else {
        // Prevent SQL injection: escape the reply
        $replyEscaped = $con->real_escape_string($reply);
        $upQry = "UPDATE tbl_complaint 
                  SET complaint_reply='$replyEscaped', complaint_status=1 
                  WHERE complaint_id=$comId";
        
        if ($con->query($upQry)) {
            echo "<script>
                alert('Reply sent successfully');
                window.location='UserComplaint.php';
            </script>";
            exit();
        } else {
            echo "<script>alert('Update failed. Please try again.');</script>";
        }
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reply to Complaint</title>
<style>
/* === MATCHING YOUR ADMIN THEME === */
.replyContainer {
  max-width: 800px;
  margin: 48px auto 32px auto;
  padding: 0 16px;
  font-family: 'Segoe UI', Arial, sans-serif;
}
.replyHeading {
  font-size: 2.2rem;
  font-weight: 600;
  letter-spacing: 1px;
  color: #23395d;
  margin-bottom: 36px;
  text-align: left;
}
.replyCard {
  background: #f7fbfe;
  border-radius: 18px;
  box-shadow: 0 4px 18px rgba(34,57,93,0.09), 0 1.5px 6px rgba(34,57,93,0.08);
  padding: 32px;
}
.replyRow {
  display: flex;
  margin-bottom: 24px;
  gap: 20px;
}
.replyLabel {
  font-size: 1.1rem;
  color: #253041;
  min-width: 140px;
  font-weight: 500;
  align-self: flex-start;
}
.replyValue {
  flex: 1;
  font-size: 1.05rem;
  color: #253041;
  padding: 12px 16px;
  background: #fff;
  border: 1.5px solid #d3dae3;
  border-radius: 10px;
  line-height: 1.5;
}
.replyTextarea {
  width: 100%;
  padding: 14px;
  border: 1.5px solid #d3dae3;
  border-radius: 10px;
  font-family: 'Segoe UI', Arial, sans-serif;
  font-size: 1.05rem;
  resize: vertical;
  min-height: 120px;
}
.replyTextarea:focus {
  border-color: #4361ee;
  box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
  outline: none;
}
.replyActions {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin-top: 20px;
}
.replyBtn {
  padding: 12px 32px;
  border-radius: 8px;
  font-size: 1.05rem;
  font-weight: 500;
  cursor: pointer;
  transition: background 0.2s;
  border: none;
  font-family: 'Segoe UI', Arial, sans-serif;
}
.replySubmit {
  background: #4CB963;
  color: white;
}
.replySubmit:hover {
  background: #35984d;
}
.replyCancel {
  background: #ff5d5d;
  color: white;
}
.replyCancel:hover {
  background: #d94646;
}
</style>
</head>
<body>

<div class="replyContainer">
  <div class="replyHeading">Reply to Complaint</div>
  
  <div class="replyCard">
    <form id="form1" name="form1" method="post" action="">
      <div class="replyRow">
        <div class="replyLabel">Subject</div>
        <div class="replyValue"><?php echo htmlspecialchars($data["complaint_subject"]); ?></div>
      </div>
      
      <div class="replyRow">
        <div class="replyLabel">Complaint</div>
        <div class="replyValue"><?php echo nl2br(htmlspecialchars($data["complaint_details"])); ?></div>
      </div>
      
      <div class="replyRow">
        <div class="replyLabel">Your Reply</div>
        <textarea name="txt_reply" id="txt_reply" class="replyTextarea"
                  placeholder="Enter your response to this complaint..."><?php 
                    echo !empty($data["complaint_reply"]) ? htmlspecialchars($data["complaint_reply"]) : ''; 
                  ?></textarea>
      </div>
      
      <div class="replyActions">
        <input type="submit" name="btn_submit" class="replyBtn replySubmit" value="Send Reply" />
        <input type="button" name="btn_cancel" class="replyBtn replyCancel" 
               value="Cancel" onclick="window.location='Complaints.php'" />
      </div>
    </form>
  </div>
</div>

</body>
</html>
<?php include("Foot.php"); ?>