<?php
include("../Assets/Connection/Connection.php");   // $con is created here
if (isset($_POST["btn_submit"])) {
    $Name    = $_POST['txt_name'];
    $Email   = $_POST['txt_email'];
    $Contact = $_POST['txt_contact'];
    $Address = $_POST['txt_address'];
    $Photo   = $_FILES['file_photo']['name'];
    $Proof   = $_FILES['file_proof']['name'];
    $License = $_FILES['file_license']['name'];
    $Place   = $_POST['sel_place'];
    $Password= $_POST['txt_pass'];

    // move all three files
    move_uploaded_file($_FILES['file_photo']['tmp_name'],  "../Assets/Files/MedicalShop/Photo/"  . $Photo);
    move_uploaded_file($_FILES['file_proof']['tmp_name'],  "../Assets/Files/MedicalShop/Proof/"  . $Proof);
    move_uploaded_file($_FILES['file_license']['tmp_name'],"../Assets/Files/MedicalShop/License/". $License);

    $insQry = "insert into tbl_medicalshop
              (medicalshop_name,medicalshop_email,medicalshop_contact,medicalshop_address,
               medicalshop_photo,medicalshop_proof,medicalshop_license,place_id,medicalshop_password)
              values('$Name','$Email','$Contact','$Address','$Photo','$Proof','$License','$Place','$Password')";

    if ($con->query($insQry)) {          // <- $con (lower-case) is correct
        echo "<script>
                alert('Inserted successfully');
                window.location='Login.php';
              </script>";
        exit;
    }
}
?>

<!-- your premium HTML/CSS/JS continues unchanged below -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Medical Shop Registration | Pharmacy Portal</title>
 



<style>
    /* Premium CSS for Medical Shop Registration */
    :root {
      --primary: #059669;
      --primary-dark: #047857;
      --secondary: #475569;
      --accent: #0d9488;
      --success: #10b981;
      --warning: #f59e0b;
      --error: #ef4444;
      --light: #f8fafc;
      --dark: #1e293b;
      --card-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
      --gradient-primary: linear-gradient(135deg, #059669 0%, #0d9488 100%);
      --gradient-accent: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: linear-gradient(135deg, #ecfdf5 0%, #f0fdfa 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      line-height: 1.6;
    }
    
    .premium-medicalshop-registration {
      width: 100%;
      max-width: 1200px;
      display: grid;
      grid-template-columns: 1fr 1.2fr;
      background: white;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: var(--card-shadow);
      min-height: 850px;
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
      background: linear-gradient(135deg, #fff 0%, #ecfdf5 100%);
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
      box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.1);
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
      box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.1);
      outline: none;
      transform: translateY(-2px);
    }
    
    .premium-file-upload {
      position: relative;
      border: 2px dashed #e2e8f0;
      border-radius: 12px;
      padding: 25px 20px;
      text-align: center;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      background: #f8fafc;
      cursor: pointer;
    }
    
    .premium-file-upload:hover {
      border-color: var(--primary);
      background: #f0fdf4;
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
      box-shadow: 0 20px 40px rgba(13, 148, 136, 0.3);
    }
    
    .premium-submit-button:active {
      transform: translateY(-1px);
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
      .premium-medicalshop-registration {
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
  <div class="premium-medicalshop-registration">
    <!-- hero / form HTML identical to your last version -->
     <div class="premium-registration-hero">
      <div class="premium-hero-content">
        <div class="premium-hero-badge">Pharmacy Registration</div>
        <h1 class="premium-hero-title">Join Our Pharmaceutical Network</h1>
        <p class="premium-hero-subtitle">
          Register your medical shop to access our comprehensive pharmacy management platform. 
          Streamline operations and serve your community better.
        </p>
        
        <ul class="premium-features-list">
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            Advanced Inventory Management
          </li>
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            Digital Prescription Processing
          </li>
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            Patient Database Management
          </li>
          <li class="premium-feature-item">
            <span class="premium-feature-icon">✓</span>
            Billing & Payment Solutions
          </li>
        </ul>
      </div>
    </div>

    <div class="premium-registration-form-section">
      <form enctype="multipart/form-data" id="form1" name="form1" method="post" action="">
        <!-- identical form fields -->
        <div class="premium-form-grid">
          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_name">Shop Name<span class="premium-required">*</span></label>
            <input required type="text" name="txt_name" id="txt_name" class="premium-form-input"
                   pattern="^[A-Z]+[a-zA-Z ]*$" placeholder="MediCare Pharmacy" />
          </div>

          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_email">Business Email<span class="premium-required">*</span></label>
            <input required type="email" name="txt_email" id="txt_email" class="premium-form-input"
                   placeholder="contact@pharmacy.com" />
          </div>

          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_contact">Contact Number<span class="premium-required">*</span></label>
            <input required type="text" name="txt_contact" id="txt_contact" class="premium-form-input"
                   pattern="[7-9]{1}[0-9]{9}" placeholder="9876543210" />
          </div>

          <div class="premium-form-group">
            <label class="premium-form-label" for="txt_address">Shop Address<span class="premium-required">*</span></label>
            <input required type="text" name="txt_address" id="txt_address" class="premium-form-input"
                   placeholder="Complete shop address with landmark" />
          </div>

          <!-- file uploads -->
          <div class="premium-form-group">
            <label class="premium-form-label">Shop Photo<span class="premium-required">*</span></label>
            <div class="premium-file-upload">
              <input required type="file" name="file_photo" id="file_photo" class="premium-file-input" accept="image/*" />
              <div class="premium-file-icon">🏪</div>
              <div class="premium-file-text">Upload Shop Photo</div>
              <div class="premium-file-hint">JPG, PNG - Max 5MB</div>
            </div>
          </div>

          <div class="premium-form-group">
            <label class="premium-form-label">Business Proof<span class="premium-required">*</span></label>
            <div class="premium-file-upload">
              <input required type="file" name="file_proof" id="file_proof" class="premium-file-input" accept="image/*,.pdf" />
              <div class="premium-file-icon">📄</div>
              <div class="premium-file-text">Upload Business Proof</div>
              <div class="premium-file-hint">GST, Registration Certificate</div>
            </div>
          </div>

          <div class="premium-form-group">
            <label class="premium-form-label">Pharmacy License<span class="premium-required">*</span></label>
            <div class="premium-file-upload">
              <input required type="file" name="file_license" id="file_license" class="premium-file-input" accept="image/*,.pdf" />
              <div class="premium-file-icon">📋</div>
              <div class="premium-file-text">Upload Pharmacy License</div>
              <div class="premium-file-hint">Valid Drug License Copy</div>
            </div>
          </div>

          <!-- location -->
          <div class="premium-form-group premium-form-full-width">
            <label class="premium-form-label">Location Details<span class="premium-required">*</span></label>
            <div class="premium-location-group">
              <select name="sel_district" id="sel_district" class="premium-form-select" required onChange="getPlace(this.value)">
                <option value="">Select District</option>
                <?php
                $selQry = "select * from tbl_district";
                $result = $con->query($selQry);
                while ($row = $result->fetch_assoc()) {
                    echo '<option value="'.$row["district_id"].'">'.$row["district_name"].'</option>';
                }
                ?>
              </select>

              <select name="sel_place" id="sel_place" class="premium-form-select" required>
                <option value="">Select Place</option>
              </select>
            </div>
          </div>

          <!-- password -->
          <div class="premium-form-group premium-form-full-width">
            <label class="premium-form-label" for="txt_pass">Secure Password<span class="premium-required">*</span></label>
            <input required type="password" name="txt_pass" id="txt_pass" class="premium-form-input"
                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                   placeholder="Create a strong password" />
          </div>
        </div>

        <button type="submit" name="btn_submit" id="btn_submit" class="premium-submit-button">
          Register Medical Shop
        </button>

        <div class="premium-security-notice">
          <span class="premium-security-icon">🔒</span>
          Your business information is secured with enterprise-grade encryption
        </div>
      </form>
    </div>
  </div>

  <script src="../Assets/JQ/jQuery.js"></script>
  <script>
    function getPlace(did){
      $.ajax({
        url:"../Assets/AjaxPages/AjaxPlace.php?did="+did,
        success:function(result){
          $("#sel_place").html(result);
        }
      });
    }
    /* ---- drag-drop file highlights (same as before) ---- */
    document.addEventListener('DOMContentLoaded',function(){
      const fileInputs=document.querySelectorAll('.premium-file-input');
      fileInputs.forEach(input=>{
        input.addEventListener('change',function(){
          const fileName=this.files[0]?.name;
          const fileText=this.parentElement.querySelector('.premium-file-text');
          if(fileName){ fileText.textContent=fileName; }
        });
      });
    });
  </script>
</body>
</html>






