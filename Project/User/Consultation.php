<?php
include("../Assets/connection/connection.php");
include("Head.php");

$did = $_GET['did']; // Assuming did is always present
$pid = $_GET['pid']; // Assuming pid is always present

if(isset($_POST["btn_submit"])) {
    $ToDate = $_POST['txt_date'];
    $Reason = $_POST['txt_reason'];
    $Slot = $_POST['sel_slot'];
    
    // Check if slot is already booked on this date for this doctor
    $checkQry = "SELECT * FROM tbl_consultation WHERE doctor_id = '$did' AND slot_id = '$Slot' AND consultation_todate = '$ToDate'";
    $resultcheck = $con->query($checkQry);
    
    if ($resultcheck->num_rows > 0) {
        ?>
        <script>
        alert("Slot already booked on this day");
        </script>
        <?php
    } else {
        $insQry = "INSERT INTO tbl_consultation(consultation_todate, consultation_reason, slot_id, patience_id, doctor_id) VALUES ('$ToDate', '$Reason', '$Slot', '$pid', '$did')";
        if($con->query($insQry)) {
            $insertedId = $con->insert_id;
            ?>
            <script>
            window.location = "MyConsultation.php?cid=<?php echo $insertedId ?>";
            alert("inserted successfully");
            </script>
            <?php
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Appointment</title>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<style>
/* Modern, clean styles scoped to appointment page */
.appointment-page {
  display: flex;
  justify-content: center;
  align-items: start;
  min-height: 100vh;
  padding: 3rem 1rem;
  background-color: #f5f7fa;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  box-sizing: border-box;
}

.appointment-container {
  background-color: #ffffff;
  max-width: 480px;
  width: 100%;
  border-radius: 12px;
  box-shadow: 0 7px 18px rgba(0,0,0,0.12);
  padding: 2.5rem 3rem;
}

.appointment-title {
  font-size: 2rem;
  font-weight: 700;
  color: #222831;
  margin-bottom: 1.8rem;
  text-align: center;
}

.appointment-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-label {
  font-weight: 600;
  margin-bottom: 0.5rem;
  color: #393e46;
  font-size: 0.95rem;
}

.form-input,
.form-textarea,
.form-select {
  font-size: 1rem;
  padding: 0.6rem 1rem;
  border-radius: 8px;
  border: 2px solid #ccc;
  outline-offset: 2px;
  outline-color: transparent;
  transition: border-color 0.25s ease, box-shadow 0.25s ease;
  font-family: inherit;
  resize: vertical;
}

.form-input:focus,
.form-textarea:focus,
.form-select:focus {
  border-color: #00adb5;
  box-shadow: 0 0 6px rgba(0, 173, 181, 0.5);
  outline-color: #00adb5;
}

#availability_info {
  font-size: 0.9rem;
  color: #00adb5;
  font-weight: 600;
  margin-top: 0.25rem;
}

.submit-wrapper {
  display: flex;
  justify-content: center;
  margin-top: 1.5rem;
}

.btn-submit {
  background-color: #00adb5;
  border: none;
  color: white;
  font-weight: 700;
  padding: 0.85rem 3rem;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1.1rem;
  transition: background-color 0.3s ease;
}

.btn-submit:hover,
.btn-submit:focus {
  background-color: #008a94;
  outline: none;
}

/* Responsive */
@media (max-width: 520px) {
  .appointment-container {
    padding: 2rem 1.5rem;
    max-width: 100%;
  }
}
</style>
<script>
$(document).ready(function(){
    $("#txt_date").change(function(){
        var selectedDate = $(this).val();
        var doctorId = "<?php echo $did; ?>";
        
        if(selectedDate != '') {
            $.ajax({
                url: "../Assets/AjaxPages/getAvailableSlots.php",
                method: "POST",
                data: {date: selectedDate, did: doctorId},
                success: function(data) {
                    $("#sel_slot").html(data.options);
                    $("#availability_info").text("Available slots: " + data.count);
                },
                dataType: "json"
            });
        } else {
            $("#sel_slot").html('<option value="">select</option>');
            $("#availability_info").text("");
        }
    });
});
</script>
</head>
<body>
<div class="appointment-page">
  <div class="appointment-container">
    <h1 class="appointment-title">Appointment</h1>
    <form id="form1" name="form1" method="post" action="" class="appointment-form" novalidate>
      
      <div class="form-group">
        <label for="txt_date" class="form-label">Date</label>
        <input required type="date" name="txt_date" id="txt_date" class="form-input" min="<?php echo date("Y-m-d") ?>" required />
        <div id="availability_info"></div>
      </div>
      
      <div class="form-group">
        <label for="txt_reason" class="form-label">Reason</label>
        <textarea name="txt_reason" id="txt_reason" rows="5" class="form-textarea" placeholder="Enter the reason for appointment" required></textarea>
      </div>
      
      <div class="form-group">
        <label for="sel_slot" class="form-label">Slot</label>
        <select name="sel_slot" id="sel_slot" class="form-select" required>
          <option value="">Select</option>
        </select>
      </div>
      
      <div class="submit-wrapper">
        <button type="submit" name="btn_submit" id="btn_submit" class="btn-submit">Submit</button>
      </div>
      
    </form>
  </div>
</div>
</body>
</html>
<?php
include("Foot.php");
?>
