<?php
include("../Assets/connection/connection.php");
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Feedback</title>
<style>
/* === EXACTLY MATCHING YOUR ADMIN THEME === */
.feedbackContainer {
  max-width: 1100px;
  margin: 48px auto 32px auto;
  padding: 0 16px;
  font-family: 'Segoe UI', Arial, sans-serif;
}
.feedbackHeading {
  font-size: 2.2rem;
  font-weight: 600;
  letter-spacing: 1px;
  color: #23395d;
  margin-bottom: 36px;
  text-align: center;
}
.feedbackGrid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 28px;
}
.feedbackCard {
  background: #f7fbfe;
  border-radius: 18px;
  box-shadow: 0 4px 18px rgba(34,57,93,0.09), 0 1.5px 6px rgba(34,57,93,0.08);
  padding: 22px;
  display: flex;
  flex-direction: column;
  transition: box-shadow 0.14s;
}
.feedbackCard:hover {
  box-shadow: 0 8px 32px rgba(34,57,93,0.17);
}
.feedbackCardHeader {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
}
.feedbackIcon {
  width: 40px;
  height: 40px;
  background: #e3e8ee;
  border: 1.5px solid #d3dae3;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #4361ee;
  font-size: 18px;
  font-weight: bold;
  flex-shrink: 0;
}
.feedbackNumber {
  font-size: 1.2rem;
  font-weight: 600;
  color: #23395d;
}
.feedbackContent {
  font-size: 1.05rem;
  color: #253041;
  line-height: 1.6;
  white-space: pre-wrap;
  background: #fff;
  padding: 16px;
  border-radius: 10px;
  border: 1px solid #e9ecef;
}

/* Responsive */
@media (max-width: 600px) {
  .feedbackCardHeader {
    flex-direction: column;
    align-items: flex-start;
  }
}
</style>
</head>
<body>

<div class="feedbackContainer">
  <div class="feedbackHeading">User Feedback</div>
  
  <div class="feedbackGrid">
    <?php
    $selQry = "SELECT * FROM tbl_feedback";
    $result = $con->query($selQry);
    $i = 0;
    if ($result && $result->num_rows > 0) {
        while ($data = $result->fetch_assoc()) {
            $i++;
    ?>
    <div class="feedbackCard">
      <div class="feedbackCardHeader">
        <div class="feedbackIcon">F</div>
        <div class="feedbackNumber">Feedback #<?php echo $i; ?></div>
      </div>
      <div class="feedbackContent">
        <?php echo htmlspecialchars($data['feedback_content']); ?>
      </div>
    </div>
    <?php
        }
    } else {
        echo '<div style="grid-column: 1 / -1; text-align: center; color: #6c757d; font-size: 1.1rem;">No feedback available</div>';
    }
    ?>
  </div>
</div>

</body>
</html>
<?php include("Foot.php"); ?>