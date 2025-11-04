<?php
include("../Assets/connection/connection.php");
if(isset($_POST["btn_sign"]))
{
	$Name=$_POST['txt_name'];
	$Email=$_POST['txt_email'];
	$Contact=$_POST['txt_contact'];
	$Address=$_POST['txt_address'];
	$Gender=$_POST['btn_gender'];
	$DOB=$_POST['txt_dob'];
	$District=$_POST['sel_district'];
	$Place=$_POST['sel_place'];
	$SecurityQuestion=$_POST['sel_securityqn'];
	$Answer=$_POST['txt_answer'];
	$Photo=$_FILES['file_photo']['name'];
	$tempPhoto=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($tempPhoto,"../Assets/Files/UserPhotos/".$Photo);
	$Password=$_POST['txt_pass'];
	$Repassword=$_POST['txt_repass'];
	$insQry="insert into tbl_user(user_name,user_email,user_contact,user_address,user_gender,user_dob,place_id,user_sqn,user_answer,user_photo,user_password)values('".$Name."','".$Email."','".$Contact."','".$Address."','".$Gender."','".$DOB."','".$Place."','".$SecurityQuestion."','".$Answer."','".$Photo."','".$Password."')";
	if($con->query($insQry))
{
	
	?>
    <script>
	alert("inserted successfully");
      window.location="Login.php";

	</script>
    <?php
	}
	}
	?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Registration | Healthcare Portal</title>
  <style>
    /* Premium CSS for User Registration */
    :root {
      --primary: #7c3aed;
      --primary-dark: #6d28d9;
      --secondary: #4b5563;
      --accent: #8b5cf6;
      --success: #10b981;
      --warning: #f59e0b;
      --error: #ef4444;
      --light: #fafafa;
      --dark: #1f2937;
      --card-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
      --gradient-primary: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
      --gradient-accent: linear-gradient(135deg, #a855f7 0%, #c084fc 100%);
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      line-height: 1.6;
    }
    
    .premium-user-registration {
      width: 100%;
      max-width: 1200px;
      display: grid;
      grid-template-columns: 1fr 1.2fr;
      background: white;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: var(--card-shadow);
      min-height: 900px;
    }
    
    .premium-registration-hero {
      background: var(--gradient-primary);
      padding: 60px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    
    .premium-hero-content {
      position: relative;
      z-index: 2;
      color: white;
    }
    
    .premium-hero-badge {
      display: inline-block;
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      padding: 8px 20px;
      border-radius: 50px;
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 30px;
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .premium-hero-title {
      font-size: 42px;
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 20px;
      background: linear-gradient(135deg, #fff 0%, #f3f4f6 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .premium-hero-subtitle {
      font-size: 18px;
      opacity: 0.9;
      margin-bottom: 40px;
      line-height: 1.6;
    }
    
    .premium-features-list {
      list-style: none;
      margin-top: 40px;
    }
    
    .premium-feature-item {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
      font-size: 16px;
    }
    
    .premium-feature-icon {
      width: 24px;
      height: 24px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      font-size: 14px;
    }
    
    .premium-registration-form-section {
      padding: 60px 50px;
      background: white;
      display: flex;
      flex-direction: column;
    }
    
    .premium-form-header {
      margin-bottom: 40px;
      text-align: center;
    }
    
    .premium-form-title {
      font-size: 32px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 10px;
    }
    
    .premium-form-subtitle {
      color: var(--secondary);
      font-size: 16px;
    }
    
    .premium-form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 25px;
      margin-bottom: 30px;
    }
    
    .premium-form-group {
      display: flex;
      flex-direction: column;
    }
    
    .premium-form-label {
      font-size: 14px;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 8px;
      display: flex;
      align-items: center;
    }
    
    .premium-required {
      color: var(--error);
      margin-left: 4px;
    }
    
    .premium-form-input {
      padding: 15px 20px;
      border: 2px solid #e5e7eb;
      border-radius: 12px;
      font-size: 15px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      background: white;
    }
    
    .premium-form-input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
      outline: none;
      transform: translateY(-2px);
    }
    
    .premium-form-select {
      padding: 15px 20px;
      border: 2px solid #e5e7eb;
      border-radius: 12px;
      font-size: 15px;
      background: white;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 20px center;
      background-size: 16px;
    }
    
    .premium-form-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
      outline: none;
      transform: translateY(-2px);
    }
    
    .premium-gender-group {
      display: flex;
      gap: 20px;
      align-items: center;
      padding: 15px 0;
    }
    
    .premium-gender-option {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }
    
    .premium-gender-radio {
      width: 18px;
      height: 18px;
      border: 2px solid #d1d5db;
      border-radius: 50%;
      position: relative;
      transition: all 0.3s ease;
    }
    
    .premium-gender-radio::after {
      content: '';
      width: 8px;
      height: 8px;
      background: var(--primary);
      border-radius: 50%;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) scale(0);
      transition: transform 0.3s ease;
    }
    
    input[type="radio"]:checked + .premium-gender-radio {
      border-color: var(--primary);
    }
    
    input[type="radio"]:checked + .premium-gender-radio::after {
      transform: translate(-50%, -50%) scale(1);
    }
    
    .premium-gender-label {
      font-size: 14px;
      color: var(--secondary);
    }
    
    .premium-file-upload {
      position: relative;
      border: 2px dashed #e5e7eb;
      border-radius: 12px;
      padding: 25px 20px;
      text-align: center;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      background: #f9fafb;
      cursor: pointer;
    }
    
    .premium-file-upload:hover {
      border-color: var(--primary);
      background: #f3f4f6;
    }
    
    .premium-file-input {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      opacity: 0;
      cursor: pointer;
    }
    
    .premium-file-icon {
      font-size: 28px;
      color: var(--secondary);
      margin-bottom: 8px;
    }
    
    .premium-file-text {
      font-size: 14px;
      color: var(--secondary);
      margin-bottom: 5px;
    }
    
    .premium-file-hint {
      font-size: 12px;
      color: #9ca3af;
    }
    
    .premium-form-full-width {
      grid-column: 1 / -1;
    }
    
    .premium-button-group {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-top: 30px;
    }
    
    .premium-submit-button {
      background: var(--gradient-accent);
      color: white;
      border: none;
      padding: 18px 40px;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      width: 100%;
    }
    
    .premium-submit-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 40px rgba(168, 85, 247, 0.3);
    }
    
    .premium-cancel-button {
      background: #f3f4f6;
      color: var(--secondary);
      border: 2px solid #e5e7eb;
      padding: 18px 40px;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      width: 100%;
    }
    
    .premium-cancel-button:hover {
      background: #e5e7eb;
      transform: translateY(-2px);
    }
    
    .premium-security-notice {
      text-align: center;
      margin-top: 20px;
      font-size: 12px;
      color: var(--secondary);
    }
    
    .premium-security-icon {
      color: var(--success);
      margin-right: 5px;
    }
    
    .premium-location-group {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }
    
    /* Responsive Design */
    @media (max-width: 1024px) {
      .premium-user-registration {
        grid-template-columns: 1fr;
        max-width: 600px;
      }
      
      .premium-registration-hero {
        display: none;
      }
      
      .premium-registration-form-section {
        padding: 40px 30px;
      }
    }
    
    @media (max-width: 640px) {
      .premium-form-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      
      .premium-location-group {
        grid-template-columns: 1fr;
      }
      
      .premium-button-group {
        grid-template-columns: 1fr;
      }
      
      .premium-registration-form-section {
        padding: 30px 20px;
      }
      
      .premium-form-title {
        font-size: 28px;
      }
    }
    
    /* Animation for form elements */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .premium-form-group {
      animation: fadeInUp 0.6s ease-out;
    }
  </style>
</head>
<body>
  <div class="premium-user-registration">
    <!-- Hero Section -->
    <div class="premium-registration-hero">
      <div class="premium-hero-content">
        <div class="premium-hero-badge">Join Our Community</div>
        <h1 class="premium-hero-title">Your Health Journey Starts Here</h1>
        <p class="premium-hero-subtitle">
          Create your personal healthcare account to access medical services, 
          book appointments, and manage your health records securely.
        </p>
        
        <ul class="premium-features-list">
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            Easy Doctor Appointments
          </li>
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            Digital Health Records
          </li>
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            Medicine Reminders
          </li>
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            24/7 Medical Support
          </li>
        </ul>
      </div>
    </div>
    
    <!-- Registration Form Section -->
    <div class="premium-registration-form-section">
      <div class="premium-form-header">
        <h2 class="premium-form-title">Create Your Account</h2>
        <p class="premium-form-subtitle">Join thousands managing their health better</p>
      </div>
      
      <form enctype="multipart/form-data" id="form1" name="form1" method="post" action="">
        <div class="premium-form-grid">
          <!-- Personal Information -->
          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_name">
              Full Name
              <span class="premium-required">*</span>
            </label>
            <input required type="text" name="txt_name" id="txt_name" class="premium-form-input"
              title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"
              pattern="^[A-Z]+[a-zA-Z ]*$"
              placeholder="John Smith" />
          </div>
          
          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_email">
              Email Address
              <span class="premium-required">*</span>
            </label>
            <input required type="email" name="txt_email" id="txt_email" class="premium-form-input"
              placeholder="your.email@example.com" />
          </div>
          
          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_contact">
              Contact Number
              <span class="premium-required">*</span>
            </label>
            <input required type="text" name="txt_contact" id="txt_contact" class="premium-form-input"
              pattern="[7-9]{1}[0-9]{9}"
              title="Phone number with 7-9 and remaining 9 digit with 0-9"
              placeholder="9876543210" />
          </div>
          
          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_dob">
              Date of Birth
              <span class="premium-required">*</span>
            </label>
            <input required type="date" name="txt_dob" id="txt_dob"   max="<?php echo date('Y-m-d', strtotime('-18 years')); ?>" 
 class="premium-form-input" />
          </div>
          
          <div class="premium-form-group premium-form-full-width">
            <label class="premium-form-label" for="txt_address">
              Complete Address
              <span class="premium-required">*</span>
            </label>
            <input required type="text" name="txt_address" id="txt_address" class="premium-form-input"
              placeholder="Enter your complete address" />
          </div>
          
          <!-- Gender Selection -->
          <div class="premium-form-group premium-form-full-width">
            <label class="premium-form-label">
              Gender
              <span class="premium-required">*</span>
            </label>
            <div class="premium-gender-group">
              <label class="premium-gender-option">
                <input required type="radio" name="btn_gender" id="rad_male" value="Male" style="display: none;" />
                <span class="premium-gender-radio"></span>
                <span class="premium-gender-label">Male</span>
              </label>
              <label class="premium-gender-option">
                <input required type="radio" name="btn_gender" id="rad_female" value="Female" style="display: none;" />
                <span class="premium-gender-radio"></span>
                <span class="premium-gender-label">Female</span>
              </label>
            </div>
          </div>
          
          <!-- Location Details -->
          <div class="premium-form-group premium-form-full-width">
            <label class="premium-form-label">
              Location Details
              <span class="premium-required">*</span>
            </label>
            <div class="premium-location-group">
              <select name="sel_district" id="sel_district" class="premium-form-select" onChange="getPlace(this.value)">
                <option value="">Select District</option>
                <?php
                $selQry="select * from tbl_district";
                $result=$con->query($selQry);
                while($data=$result->fetch_assoc())
                {
                ?>
                <option value="<?php echo $data["district_id"];?>">
                  <?php echo $data["district_name"]?>
                </option>
                <?php
                }
                ?>
              </select>
              
              <select name="sel_place" id="sel_place" class="premium-form-select">
                <option value="">Select Place</option>
              </select>
            </div>
          </div>
          
          <!-- Security Questions -->
          <div class="premium-form-group">
            <label class="premium-form-label" for="sel_securityqn">
              Security Question
              <span class="premium-required">*</span>
            </label>
            <select name="sel_securityqn" id="sel_securityqn" class="premium-form-select">
              <option value="">Select Question</option>
              <option value="favourite food">What is your favourite food?</option>
              <option value="favourite flower">What is your favourite flower?</option>
            </select>
          </div>
          
          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_answer">
              Your Answer
              <span class="premium-required">*</span>
            </label>
            <input required type="text" name="txt_answer" id="txt_answer" class="premium-form-input"
              placeholder="Enter your answer" />
          </div>
          
          <!-- Profile Photo -->
          <div class="premium-form-group">
            <label class="premium-form-label">
              Profile Photo
              <span class="premium-required">*</span>
            </label>
            <div class="premium-file-upload">
              <input required type="file" name="file_photo" id="file_photo" class="premium-file-input" />
              <div class="premium-file-icon">📷</div>
              <div class="premium-file-text">Upload Profile Photo</div>
              <div class="premium-file-hint">JPG, PNG - Max 5MB</div>
            </div>
          </div>
          
          <!-- Passwords -->
          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_pass">
              Password
              <span class="premium-required">*</span>
            </label>
            <input required type="password" name="txt_pass" id="txt_pass" class="premium-form-input"
              pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
              title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
              placeholder="Create strong password" />
          </div>
          
          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_repass">
              Confirm Password
              <span class="premium-required">*</span>
            </label>
            <input required type="password" name="txt_repass" id="txt_repass" class="premium-form-input"
              pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
              title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
              placeholder="Re-enter your password" />
          </div>
        </div>
        
        <div class="premium-button-group">
          <button type="submit" name="btn_sign" id="btn_sign" class="premium-submit-button">
            Create Account
          </button>
          <button type="reset" name="btn_cancel" id="btn_cancel" class="premium-cancel-button">
            Cancel
          </button>
        </div>
        
        <div class="premium-security-notice">
          <span class="premium-security-icon">🔒</span>
          Your personal information is protected with bank-level security
        </div>
      </form>
    </div>
  </div>
  
  <script src="../Assets/JQ/jQuery.js"></script>
  <script>
    function getPlace(did) {
      $.ajax({
        url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
        success: function (result) {
          $("#sel_place").html(result);
        }
      });
    }
    
    // Enhanced file input functionality
    document.addEventListener('DOMContentLoaded', function() {
      const fileInputs = document.querySelectorAll('.premium-file-input');
      
      fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
          const fileName = e.target.files[0]?.name;
          const fileUpload = this.parentElement;
          const fileText = fileUpload.querySelector('.premium-file-text');
          
          if (fileName) {
            fileText.textContent = fileName;
            fileUpload.style.borderColor = '#10b981';
            fileUpload.style.background = '#f0fdf4';
          }
        });
        
        // Add drag and drop functionality
        input.addEventListener('dragover', function(e) {
          e.preventDefault();
          this.parentElement.style.borderColor = '#7c3aed';
          this.parentElement.style.background = '#f3f4f6';
        });
        
        input.addEventListener('dragleave', function(e) {
          e.preventDefault();
          this.parentElement.style.borderColor = '#e5e7eb';
          this.parentElement.style.background = '#f9fafb';
        });
      });

      // Password confirmation validation
      const password = document.getElementById('txt_pass');
      const confirmPassword = document.getElementById('txt_repass');
      
      function validatePassword() {
        if (password.value !== confirmPassword.value) {
          confirmPassword.setCustomValidity("Passwords don't match");
        } else {
          confirmPassword.setCustomValidity('');
        }
      }
      
      password.addEventListener('change', validatePassword);
      confirmPassword.addEventListener('keyup', validatePassword);
    });
  </script>
</body>
</html>