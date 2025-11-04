<?php
include("../Assets/connection/connection.php");
session_start();

if (isset($_POST['btn_submit'])) {

	$email = $_POST['txt_email'];
	$pass = $_POST['txt_pass'];

	/* ---------- 1.  ADMIN  ---------- */
	$selAdmin = "SELECT * FROM tbl_admin 
                 WHERE admin_email='$email' AND admin_password='$pass'";
	$resAdmin = $con->query($selAdmin);
	if ($row = $resAdmin->fetch_assoc()) {
		$_SESSION['aid'] = $row['admin_id'];
		$_SESSION['aname'] = $row['admin_name'];
		header("Location:../Admin/HomePage.php");
		exit();
	}

	/* ---------- 2.  USER  ---------- */
	$selUser = "SELECT * FROM tbl_user 
                WHERE user_email='$email' AND user_password='$pass'";
	$resUser = $con->query($selUser);
	if ($row = $resUser->fetch_assoc()) {
		$_SESSION['uid'] = $row['user_id'];
		$_SESSION['uname'] = $row['user_name'];
		header("Location:../User/HomePage.php");
		exit();
	}

	/* ---------- 3.  MEDICAL-SHOP  (with status) ---------- */
	$selShop = "SELECT * FROM tbl_medicalshop 
                WHERE medicalshop_email='$email' AND medicalshop_password='$pass'";
	$resShop = $con->query($selShop);
	if ($row = $resShop->fetch_assoc()) {
		if ($row['medicalshop_status'] == 0) {          // pending
			echo "<script>alert('Shop verification pending');</script>";
		} elseif ($row['medicalshop_status'] == 2) {    // rejected
			echo "<script>alert('Shop registration rejected');</script>";
		} else {                                        // approved
			$_SESSION['mid'] = $row['medicalshop_id'];
			$_SESSION['mname'] = $row['medicalshop_name'];
			header("Location:../MedicalShop/HomePage.php");
			exit();
		}
	}

	/* ---------- 4.  DOCTOR  (with status) ---------- */
	$selDoc = "SELECT * FROM tbl_doctor 
               WHERE doctor_email='$email' AND doctor_password='$pass'";
	$resDoc = $con->query($selDoc);
	if ($row = $resDoc->fetch_assoc()) {
		if ($row['doctor_status'] == 0) {               // pending
			echo "<script>alert('Doctor verification pending');</script>";
		} elseif ($row['doctor_status'] == 2) {         // rejected
			echo "<script>alert('Doctor registration rejected');</script>";
		} else {                                        // approved
			$_SESSION['did'] = $row['doctor_id'];
			$_SESSION['dname'] = $row['doctor_name'];
			header("Location:../Doctor/HomePage.php");
			exit();
		}
	}

	/* ---------- 5.  NOTHING MATCHED  ---------- */
	echo "<script>alert('Invalid e-mail or password');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>MediCare :: Login</title>
	<style>
		/* Premium CSS for Login Page */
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

		.premium-login-container {
			width: 100%;
			max-width: 480px;
			background: white;
			border-radius: 24px;
			overflow: hidden;
			box-shadow: var(--card-shadow);
		}

		.premium-login-header {
			background: var(--gradient-primary);
			padding: 50px 40px;
			text-align: center;
			color: white;
		}

		.premium-login-logo {
			font-size: 42px;
			font-weight: 800;
			margin-bottom: 12px;
		}

		.premium-login-subtitle {
			font-size: 18px;
			opacity: 0.9;
			font-weight: 300;
		}

		.premium-login-form {
			padding: 50px 40px;
		}

		.premium-form-group {
			margin-bottom: 28px;
		}

		.premium-form-label {
			display: block;
			font-size: 14px;
			font-weight: 600;
			color: var(--dark);
			margin-bottom: 10px;
			text-transform: uppercase;
			letter-spacing: 0.5px;
		}

		.premium-form-input {
			width: 100%;
			padding: 16px 20px;
			border: 2px solid #e2e8f0;
			border-radius: 12px;
			font-size: 16px;
			transition: all 0.3s ease;
			background: white;
		}

		.premium-form-input:focus {
			border-color: var(--primary);
			box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
			outline: none;
		}

		.premium-form-input::placeholder {
			color: #94a3b8;
		}

		.premium-password-container {
			position: relative;
		}

		.premium-password-toggle {
			position: absolute;
			right: 16px;
			top: 50%;
			transform: translateY(-50%);
			background: none;
			border: none;
			color: var(--secondary);
			cursor: pointer;
			font-size: 16px;
			padding: 8px;
			border-radius: 6px;
			transition: all 0.3s ease;
		}

		.premium-password-toggle:hover {
			background: #f1f5f9;
			color: var(--primary);
		}

		.premium-login-button {
			width: 100%;
			background: var(--gradient-accent);
			color: white;
			border: none;
			padding: 18px;
			border-radius: 12px;
			font-size: 16px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.3s ease;
			margin-top: 10px;
		}

		.premium-login-button:hover {
			transform: translateY(-2px);
			box-shadow: 0 10px 25px rgba(6, 182, 212, 0.3);
		}

		.premium-login-links {
			margin-top: 35px;
		}

		.premium-links-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
			margin-bottom: 25px;
		}

		.premium-link-button {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			padding: 14px 16px;
			background: #f8fafc;
			color: var(--secondary);
			text-decoration: none;
			border-radius: 10px;
			font-size: 14px;
			font-weight: 500;
			text-align: center;
			transition: all 0.3s ease;
			border: 2px solid transparent;
		}

		.premium-link-button:hover {
			background: white;
			border-color: var(--primary);
			color: var(--primary);
		}

		.premium-forgot-link {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			color: var(--primary);
			text-decoration: none;
			font-size: 14px;
			font-weight: 500;
			text-align: center;
			padding: 12px;
			border-radius: 8px;
		}

		.premium-forgot-link:hover {
			background: #f1f5f9;
		}

		.premium-login-footer {
			margin-top: 35px;
			padding-top: 25px;
			border-top: 1px solid #e2e8f0;
			text-align: center;
		}

		.premium-footer-text {
			font-size: 13px;
			color: var(--secondary);
			margin-bottom: 12px;
		}

		.premium-security-badge {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			background: #f0fdf4;
			color: #059669;
			padding: 10px 18px;
			border-radius: 20px;
			font-size: 13px;
			font-weight: 500;
		}

		/* Responsive Design */
		@media (max-width: 480px) {
			.premium-login-form {
				padding: 40px 30px;
			}

			.premium-login-header {
				padding: 40px 30px;
			}

			.premium-links-grid {
				grid-template-columns: 1fr;
				gap: 10px;
			}

			.premium-login-logo {
				font-size: 36px;
			}
		}
	</style>
</head>

<body>
	<div class="premium-login-container">
		<!-- Login Header -->
		<div class="premium-login-header">
			<div class="premium-login-logo">🩺 MediCare</div>
			<div class="premium-login-subtitle">Secure Healthcare Portal Access</div>
		</div>

		<!-- Login Form -->
		<form id="form1" name="form1" method="post" action="" class="premium-login-form">
			<div class="premium-form-group">
				<label class="premium-form-label" for="txt_email">Email Address</label>
				<input required type="email" name="txt_email" id="txt_email" class="premium-form-input"
					placeholder="Enter your registered email" />
			</div>

			<div class="premium-form-group">
				<label class="premium-form-label" for="txt_pass">Password</label>
				<div class="premium-password-container">
					<input required type="password" name="txt_pass" id="txt_pass" class="premium-form-input"
						placeholder="Enter your secure password" />
					<button type="button" class="premium-password-toggle" id="passwordToggle">
						👁️
					</button>
				</div>
			</div>

			<button type="submit" name="btn_submit" id="btn_submit" class="premium-login-button">
				Sign In to Account
			</button>

			<div class="premium-login-links">
				<div class="premium-links-grid">
					<a href="Doctor.php" class="premium-link-button">
						👨‍⚕️ Doctor Sign Up
					</a>
					<a href="MedicalshopRegistration.php" class="premium-link-button">
						🏪 Medical Shop
					</a>
					<a href="UserRegistration.php" class="premium-link-button">
						👤 User Registration
					</a>
					<a href="ForgotPassword.php" class="premium-link-button">
						🔑 Forgot Password
					</a>
				</div>
			</div>

			
		</form>
	</div>

	<script>
		// Password toggle functionality
		document.addEventListener('DOMContentLoaded', function() {
			const passwordToggle = document.getElementById('passwordToggle');
			const passwordInput = document.getElementById('txt_pass');
			
			passwordToggle.addEventListener('click', function() {
				const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
				passwordInput.setAttribute('type', type);
				
				// Toggle eye icon
				this.textContent = type === 'password' ? '👁️' : '🔒';
			});
		});
	</script>
</body>

</html>