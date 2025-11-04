<!-- <?php
session_start();

include("../Assets/Connection/Connection.php");

// Fetch counts dynamically
function getCount($con, $table) {
    $qry = "SELECT COUNT(*) AS cnt FROM $table";
    $res = $con->query($qry);
    if ($res && $row = $res->fetch_assoc()) {
        return (int)$row['cnt'];
    }
    return 0;
}

// Database counts
$totalUsers      = getCount($con, "tbl_user");
$totalDoctors    = getCount($con, "tbl_doctor");
$totalShops      = getCount($con, "tbl_medicalshop");
$totalMedicines  = getCount($con, "tbl_medicine");
$totalBookings   = getCount($con, "tbl_booking");
$totalComplaints = getCount($con, "tbl_complaint");
?>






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

    <!--  Medical Shop Verification -->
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
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-home"></i>
                </span> Dashboard
              </h3>
              <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                  </li>
                </ul>
              </nav>
            </div>
<div class="row">
  <!-- Total Users -->
  <div class="col-md-4 stretch-card grid-margin">
    <div class="card bg-gradient-info card-img-holder text-white">
      <div class="card-body">
        <img src="../Assets/Templates/Admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
        <h4 class="font-weight-normal mb-3">Registered Users 
          <i class="mdi mdi-account-multiple mdi-24px float-end"></i>
        </h4>
        <h2 class="mb-5"><?php echo number_format($totalUsers); ?></h2>
        <h6 class="card-text">Active user accounts</h6>
      </div>
    </div>
  </div>

  <!-- Total Doctors -->
  <div class="col-md-4 stretch-card grid-margin">
    <div class="card bg-gradient-success card-img-holder text-white">
      <div class="card-body">
        <img src="../Assets/Templates/Admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
        <h4 class="font-weight-normal mb-3">Registered Doctors 
          <i class="mdi mdi-stethoscope mdi-24px float-end"></i>
        </h4>
        <h2 class="mb-5"><?php echo number_format($totalDoctors); ?></h2>
        <h6 class="card-text">Verified doctors on system</h6>
      </div>
    </div>
  </div>

  <!-- Total Medical Shops -->
  <div class="col-md-4 stretch-card grid-margin">
    <div class="card bg-gradient-danger card-img-holder text-white">
      <div class="card-body">
        <img src="../Assets/Templates/Admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
        <h4 class="font-weight-normal mb-3">Medical Shops 
          <i class="mdi mdi-hospital-building mdi-24px float-end"></i>
        </h4>
        <h2 class="mb-5"><?php echo number_format($totalShops); ?></h2>
        <h6 class="card-text">Approved shop accounts</h6>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Total Medicines -->
  <div class="col-md-4 stretch-card grid-margin">
    <div class="card bg-gradient-warning card-img-holder text-white">
      <div class="card-body">
        <img src="../Assets/Templates/Admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
        <h4 class="font-weight-normal mb-3">Available Medicines 
          <i class="mdi mdi-pill mdi-24px float-end"></i>
        </h4>
        <h2 class="mb-5"><?php echo number_format($totalMedicines); ?></h2>
        <h6 class="card-text">Listed in all shops</h6>
      </div>
    </div>
  </div>

  <!-- Total Bookings -->
  <div class="col-md-4 stretch-card grid-margin">
    <div class="card bg-gradient-primary card-img-holder text-white">
      <div class="card-body">
        <img src="../Assets/Templates/Admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
        <h4 class="font-weight-normal mb-3">Total Bookings 
          <i class="mdi mdi-book-open-page-variant mdi-24px float-end"></i>
        </h4>
        <h2 class="mb-5"><?php echo number_format($totalBookings); ?></h2>
        <h6 class="card-text">All completed and pending bookings</h6>
      </div>
    </div>
  </div>

  <!-- Total Complaints -->
  <div class="col-md-4 stretch-card grid-margin">
    <div class="card bg-gradient-secondary card-img-holder text-white">
      <div class="card-body">
        <img src="../Assets/Templates/Admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
        <h4 class="font-weight-normal mb-3">Complaints 
          <i class="mdi mdi-alert-circle-outline mdi-24px float-end"></i>
        </h4>
        <h2 class="mb-5"><?php echo number_format($totalComplaints); ?></h2>
        <h6 class="card-text">Pending or resolved issues</h6>
      </div>
    </div>
  </div>
</div>
           
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
          <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2025 <a href="https://www.bootstrapdash.com/" target="_blank">MediCare</a>. All rights reserved. Distributed by <a href="http://themewagon.com" target="_blank">PCPL</a></span>
              <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"> <i class="mdi mdi-heart text-danger"></i></span>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="../Assets/Templates/Admin/assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="../Assets/Templates/Admin/assets/vendors/chart.js/chart.umd.js"></script>
    <script src="../Assets/Templates/Admin/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="../Assets/Templates/Admin/assets/js/off-canvas.js"></script>
    <script src="../Assets/Templates/Admin/assets/js/misc.js"></script>
    <script src="../Assets/Templates/Admin/assets/js/settings.js"></script>
    <script src="../Assets/Templates/Admin/assets/js/todolist.js"></script>
    <script src="../Assets/Templates/Admin/assets/js/jquery.cookie.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="../Assets/Templates/Admin/assets/js/dashboard.js"></script>
    <!-- End custom js for this page -->
  </body>
</html>