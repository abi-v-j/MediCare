




<!DOCTYPE html>
<html lang="en">
  <head>
  Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>MediCare</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="../Assets/Templates/Admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../Assets/Templates/Admin/assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="../Assets/Templates/Admin/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../Assets/Templates/Admin/assets/vendors/font-awesome/css/font-awesome.min.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="../Assets/Templates/Admin/assets/vendors/font-awesome/css/font-awesome.min.css" />
    <link rel="stylesheet" href="../Assets/Templates/Admin/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="../Assets/Templates/Admin/assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="../Assets/Templates/Admin/assets/images/favicon.png" />
  </head>
  <body>
    <div class="container-scroller">
     
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
          <a class="navbar-brand brand-logo" href="index.html"><img src="../Assets/Templates/Admin/assets/images/logo.svg" alt="logo" /></a>
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="../Assets/Templates/Admin/assets/images/logo-mini.svg" alt="logo" /></a>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-stretch">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
          </button>
          
       
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
      </nav>
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
       <nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item nav-profile"></li>

    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link" href="HomePage.php">
        <span class="menu-title">Dashboard</span>
        <i class="mdi mdi-home menu-icon"></i>
      </a>
    </li>

    <!-- Location -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#location" aria-expanded="false" aria-controls="location">
        <span class="menu-title">Location</span>
        <i class="menu-arrow"></i>
        <i class="mdi mdi-crosshairs-gps menu-icon"></i>
      </a>
      <div class="collapse" id="location">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="District.php">District</a></li>
          <li class="nav-item"><a class="nav-link" href="Place.php">Place</a></li>
        </ul>
      </div>
    </li>

    <!-- Doctor Verification -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#doctor" aria-expanded="false" aria-controls="doctor">
        <span class="menu-title">Doctor Verification</span>
        <i class="menu-arrow"></i>
        <i class="mdi mdi-account-heart menu-icon"></i>
      </a>
      <div class="collapse" id="doctor">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="VerifyDoctor.php">Verify List</a></li>
          <li class="nav-item"><a class="nav-link" href="AcceptDoctor.php">Accept List</a></li>
          <li class="nav-item"><a class="nav-link" href="RejectDoctor.php">Reject List</a></li>
        </ul>
      </div>
    </li>

    <!-- Medical Shop Verification -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#medicalshop" aria-expanded="false" aria-controls="medicalshop">
        <span class="menu-title">Shop Verification</span>
        <i class="menu-arrow"></i>
        <i class="mdi mdi-hospital-building menu-icon"></i>
      </a>
      <div class="collapse" id="medicalshop">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="VerifyMedicalshop.php">Verify List</a></li>
          <li class="nav-item"><a class="nav-link" href="AcceptMedicalshop.php">Accept List</a></li>
          <li class="nav-item"><a class="nav-link" href="RejectMedicalshop.php">Reject List</a></li>
        </ul>
      </div>
    </li>

    <!-- Department -->
    <li class="nav-item">
      <a class="nav-link" href="Department.php">
        <span class="menu-title">Department</span>
        <i class="mdi mdi-domain menu-icon"></i>
      </a>
    </li>

    <!-- Complaints -->
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#complaints" aria-expanded="false" aria-controls="complaints">
        <span class="menu-title">Complaints</span>
        <i class="menu-arrow"></i>
        <i class="mdi mdi-message-alert menu-icon"></i>
      </a>
      <div class="collapse" id="complaints">
        <ul class="nav flex-column sub-menu">
          <!-- <li class="nav-item"><a class="nav-link" href="UserComplaint.php">User Complaint</a></li> -->
          <li class="nav-item"><a class="nav-link" href="ViewComplaint.php">View Complaint</a></li>
        </ul>
      </div>
    </li>

    <!-- Feedback -->
    <li class="nav-item">
      <a class="nav-link" href="ViewFeedback.php">
        <span class="menu-title">Feedback</span>
        <i class="mdi mdi-comment-text menu-icon"></i>
      </a>
    </li>

    <!-- User List -->
    <li class="nav-item">
      <a class="nav-link" href="UserList.php">
        <span class="menu-title">User List</span>
        <i class="mdi mdi-account-multiple menu-icon"></i>
      </a>
    </li>

    <!-- Admin Registration -->
    <li class="nav-item">
      <a class="nav-link" href="Logout.php">
        <span class="menu-title">Logout</span>
        <i class="mdi mdi-account-plus menu-icon"></i>
      </a>
    </li>

  </ul>
</nav>

        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              
              
            </div>
            <div class="row">
              <div class="col-md-12 stretch-card grid-margin">
                <div class="card  ">