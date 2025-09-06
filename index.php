<?php
	session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Online Volunteer Management System</title>

	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

	<style>
		* {
			box-sizing: border-box;
			padding: 0;
			margin: 0;
		}

		body {
			font-family: 'Poppins', sans-serif;
			background-color: #f9f9f9;
			color: #333;
		}

		.wrapper {
			min-height: 100vh;
			display: flex;
			flex-direction: column;
		}

		/* Header */
		header {
			background-color: #0d0d0d;
			padding: 15px 30px;
			display: flex;
			justify-content: space-between;
			align-items: center;
			flex-wrap: wrap;
			box-shadow: 0 2px 10px rgba(0,0,0,0.2);
		}

		.logo h1 {
			color: #ffffff;
			font-size: 22px;
			font-weight: 600;
		}

		nav {
			position: relative;
		}

		nav ul {
			list-style: none;
			display: flex;
			gap: 20px;
		}

		nav a {
			color: #ffffff;
			text-decoration: none;
			font-weight: 500;
			transition: 0.3s;
		}

		nav a:hover {
			color: #ffcc00;
		}

		.menu-icon {
			display: none;
			flex-direction: column;
			cursor: pointer;
			gap: 5px;
		}

		.menu-icon div {
			width: 25px;
			height: 3px;
			background-color: white;
		}

		@media (max-width: 768px) {
			nav ul {
				flex-direction: column;
				background-color: #000;
				position: absolute;
				right: 0;
				top: 60px;
				width: 200px;
				display: none;
				padding: 15px;
				border-radius: 8px;
			}

			nav ul.active {
				display: block;
			}

			.menu-icon {
				display: flex;
			}
		}

		/* Hero Section */
		.hero {
			position: relative;
			text-align: center;
			color: white;
			padding: 150px 20px;
			background-image: url('images/background-image.jpg');
			background-size: cover;
			background-position: center;
			background-repeat: no-repeat;
		}

		.hero::before {
			content: "";
			position: absolute;
			top: 0;
			left: 0;
			height: 100%;
			width: 100%;
			background-color: rgba(0, 0, 0, 0.6);
			z-index: 1;
		}

		.hero-content {
			position: relative;
			z-index: 2;
			max-width: 800px;
			margin: auto;
		}

		.hero-content h1 {
			font-size: 42px;
			margin-bottom: 15px;
		}

		.hero-content p {
			font-size: 20px;
			line-height: 1.6;
		}

		/* Info Sections */
		.info-section {
			background-color:rgb(183, 200, 231);
			padding: 60px 20px;
			text-align: center;
		}

		.info-section h2 {
			font-size: 30px;
			margin-bottom: 20px;
			color: #222;
		}

		.info-section p {
			font-size: 18px;
			max-width: 700px;
			margin: auto;
			color: #555;
		}

		/* Footer (optional if you have one) */
	</style>

	<script>
		function toggleMenu() {
			document.getElementById('navList').classList.toggle('active');
		}
	</script>
</head>

<body>
	<div class="wrapper">
		<header>
			<div class="logo">
				<h1>ONLINE Volunteer MANAGEMENT SYSTEM</h1>
			</div>

			<nav>
				<div class="menu-icon" onclick="toggleMenu()">
					<div></div>
					<div></div>
					<div></div>
				</div>

				<ul id="navList">
					<li><a href="index.php">HOME</a></li>
					<?php if(isset($_SESSION['login_user'])) { ?>
						<li><a href="Volunteer.php">Details</a></li>
						<li><a href="logout.php">LOGOUT</a></li>
					<?php } else { ?>
						<li><a href="Login.php">Volunteer_LOGIN</a></li>
						<li><a href="VolunteerRegistration.php">Volunteer_SIGN-UP</a></li>
						<li><a href="admin_login.php">Admin_Login</a></li>
						<li><a href="companyLogin.php">Company_LOGIN</a></li>
						<li><a href="companySignUp.php">Company_Registration</a></li>
					<?php } ?>
				</ul>
			</nav>
		</header>

		<!-- Hero Section -->
		<section class="hero">
			<div class="hero-content">
				<h1>Empowering Change Through Volunteering</h1>
				<p>Join our community-driven platform to connect passionate volunteers with meaningful opportunities. 
				Together, we build stronger communities and create lasting impact.</p>
			</div>
		</section>

		<!-- Info Section -->
		<section class="info-section">
			<h2>Volunteer Office Working Hours</h2>
			<p>Our support team is available Monday to Friday.<br> <strong>Opens at:</strong> 09:00 AM | <strong>Closes at:</strong> 03:00 PM</p>
		</section>
	</div>

	<?php include "footer.php"; ?>
</body>
</html>
