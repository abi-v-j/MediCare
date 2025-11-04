<?php
include("../Assets/connection/connection.php");
if (isset($_POST["btn_submit"])) {
  $Name = $_POST['txt_name'];
  $Email = $_POST['txt_email'];
  $Contact = $_POST['txt_contact'];
  $Address = $_POST['txt_address'];
  $Photo = $_FILES['file_photo']['name'];
  $Proof = $_FILES['file_proof']['name'];
  $tempPhoto = $_FILES['file_photo']['tmp_name'];
  $tempProof = $_FILES['file_proof']['tmp_name'];
  move_uploaded_file($tempPhoto, "../Assets/Files/Doctor/Photo/" . $Photo);
  move_uploaded_file($tempProof, "../Assets/Files/Doctor/Proof/" . $Proof);
  $Department = $_POST['sel_department'];
  $Password = $_POST['txt_pass'];
  $Type = $_POST['sel_type'];
  $insQry = "insert into tbl_doctor(doctor_name,doctor_email,doctor_contact,doctor_address,doctor_photo,doctor_proof,department_id,doctor_password,doctor_type)values('" . $Name . "','" . $Email . "','" . $Contact . "','" . $Address . "','" . $Photo . "','" . $Proof . "','" . $Department . "','" . $Password . "','" . $Type . "')";
  if ($con->query($insQry)) {
    ?>
    <script>
      alert("Inserted successfully");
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
  <title>Doctor Registration | Medical Portal</title>
  <style>
    /* Premium CSS for Doctor Registration Form */
    :root {
      --primary: #2563eb;
      --primary-dark: #1d4ed8;
      --secondary: #64748b;
      --accent: #06b6d4;
      --success: #10b981;
      --warning: #f59e0b;
      --error: #ef4444;
      --light: #f8fafc;
      --dark: #1e293b;
      --card-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
      --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --gradient-accent: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%);
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      line-height: 1.6;
    }
    
    .premium-doctor-registration {
      width: 100%;
      max-width: 1200px;
      display: grid;
      grid-template-columns: 1fr 1.2fr;
      background: white;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: var(--card-shadow);
      min-height: 800px;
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
      background: linear-gradient(135deg, #fff 0%, #e2e8f0 100%);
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
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      font-size: 15px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      background: white;
    }
    
    .premium-form-input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
      outline: none;
      transform: translateY(-2px);
    }
    
    .premium-form-select {
      padding: 15px 20px;
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      font-size: 15px;
      background: white;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 20px center;
      background-size: 16px;
    }
    
    .premium-form-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
      outline: none;
      transform: translateY(-2px);
    }
    
    .premium-file-upload {
      position: relative;
      border: 2px dashed #e2e8f0;
      border-radius: 12px;
      padding: 30px 20px;
      text-align: center;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      background: #f8fafc;
      cursor: pointer;
    }
    
    .premium-file-upload:hover {
      border-color: var(--primary);
      background: #f1f5f9;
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
      font-size: 32px;
      color: var(--secondary);
      margin-bottom: 10px;
    }
    
    .premium-file-text {
      font-size: 14px;
      color: var(--secondary);
      margin-bottom: 5px;
    }
    
    .premium-file-hint {
      font-size: 12px;
      color: #94a3b8;
    }
    
    .premium-form-full-width {
      grid-column: 1 / -1;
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
      margin-top: 20px;
      width: 100%;
      position: relative;
      overflow: hidden;
    }
    
    .premium-submit-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 40px rgba(6, 182, 212, 0.3);
    }
    
    .premium-submit-button:active {
      transform: translateY(-1px);
    }
    
    .premium-form-divider {
      display: flex;
      align-items: center;
      margin: 30px 0;
      color: var(--secondary);
      font-size: 14px;
    }
    
    .premium-form-divider::before,
    .premium-form-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #e2e8f0;
    }
    
    .premium-form-divider span {
      padding: 0 15px;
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
    
    /* Responsive Design */
    @media (max-width: 1024px) {
      .premium-doctor-registration {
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
    
    .premium-form-group:nth-child(1) { animation-delay: 0.1s; }
    .premium-form-group:nth-child(2) { animation-delay: 0.2s; }
    .premium-form-group:nth-child(3) { animation-delay: 0.3s; }
    .premium-form-group:nth-child(4) { animation-delay: 0.4s; }
    .premium-form-group:nth-child(5) { animation-delay: 0.5s; }
    .premium-form-group:nth-child(6) { animation-delay: 0.6s; }
  </style>
</head>
<body>
  <div class="premium-doctor-registration">
    <!-- Hero Section -->
    <div class="premium-registration-hero">
      <div class="premium-hero-content">
        <div class="premium-hero-badge">Join Our Medical Team</div>
        <h1 class="premium-hero-title">Transform Healthcare with Excellence</h1>
        <p class="premium-hero-subtitle">
          Register today to become part of our prestigious medical community. 
          Access advanced tools, connect with patients, and elevate your medical practice.
        </p>
        
        <ul class="premium-features-list">
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            Advanced Patient Management System
          </li>
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            Secure Digital Medical Records
          </li>
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            24/7 Technical Support
          </li>
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            Integrated Telemedicine Platform
          </li>
        </ul>
      </div>
    </div>
    
    <!-- Registration Form Section -->
    <div class="premium-registration-form-section">
      <div class="premium-form-header">
        <h2 class="premium-form-title">Doctor Registration</h2>
        <p class="premium-form-subtitle">Complete your professional profile to get started</p>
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
              placeholder="Dr. John Smith" />
          </div>
          
          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_email">
              Email Address
              <span class="premium-required">*</span>
            </label>
            <input required type="email" name="txt_email" id="txt_email" class="premium-form-input"
              placeholder="doctor@hospital.com" />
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
            <label class="premium-form-label" for="txt_address">
              Professional Address
              <span class="premium-required">*</span>
            </label>
            <input required type="text" name="txt_address" id="txt_address" class="premium-form-input"
              placeholder="Hospital/Clinic Address" />
          </div>
          
          <!-- File Uploads -->
          <div class="premium-form-group">
            <label class="premium-form-label">
              Profile Photo
              <span class="premium-required">*</span>
            </label>
            <div class="premium-file-upload">
              <input required type="file" name="file_photo" id="file_photo" class="premium-file-input" />
              <div class="premium-file-icon">📷</div>
              <div class="premium-file-text">Upload Professional Photo</div>
              <div class="premium-file-hint">JPG, PNG - Max 5MB</div>
            </div>
          </div>
          
          <div class="premium-form-group">
            <label class="premium-form-label">
              Medical Proof
              <span class="premium-required">*</span>
            </label>
            <div class="premium-file-upload">
              <input required type="file" name="file_proof" id="file_proof" class="premium-file-input" />
              <div class="premium-file-icon">📄</div>
              <div class="premium-file-text">Upload Medical License</div>
              <div class="premium-file-hint">PDF, JPG - Max 10MB</div>
            </div>
          </div>
          
          <!-- Professional Details -->
          <div class="premium-form-group">
            <label class="premium-form-label" for="sel_department">
              Department
              <span class="premium-required">*</span>
            </label>
            <select name="sel_department" id="sel_department" class="premium-form-select">
              <option value="">Select Department</option>
              <?php
              $selQry = "select * from tbl_department";
              $result = $con->query($selQry);
              while ($data = $result->fetch_assoc()) {
                ?>
                <option value="<?php echo $data["department_id"]; ?>">
                  <?php echo $data["department_name"] ?>
                </option>
                <?php
              }
              ?>
            </select>
          </div>
          
          <div class="premium-form-group">
            <label class="premium-form-label" for="sel_type">
              Practice Type
              <span class="premium-required">*</span>
            </label>
            <select name="sel_type" id="sel_type" class="premium-form-select">
              <option value="">Select Type</option>
              <option value="1">Government</option>
              <option value="0">Private</option>
            </select>
          </div>
          
          <!-- Password -->
          <div class="premium-form-group premium-form-full-width">
            <label class="premium-form-label" for="txt_pass">
              Secure Password
              <span class="premium-required">*</span>
            </label>
            <input required type="password" name="txt_pass" id="txt_pass" class="premium-form-input"
              pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
              title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
              placeholder="Create a strong password" />
          </div>
        </div>
        
        <button type="submit" name="btn_submit" id="btn_submit" class="premium-submit-button">
          Complete Registration
        </button>
        
        <div class="premium-security-notice">
          <span class="premium-security-icon">🔒</span>
          Your information is secured with 256-bit SSL encryption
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
          this.parentElement.style.borderColor = '#2563eb';
          this.parentElement.style.background = '#eff6ff';
        });
        
        input.addEventListener('dragleave', function(e) {
          e.preventDefault();
          this.parentElement.style.borderColor = '#e2e8f0';
          this.parentElement.style.background = '#f8fafc';
        });
      });
    });
  </script>
</body>
</html>