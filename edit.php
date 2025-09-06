<?php
	include "navbar.php";
	include "DBConnect.php";
?>
<!DOCTYPE html>
<html>
<head>
	<title>Edit Profile</title>
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
	<style type="text/css">
		* {
			box-sizing: border-box;
		}
		
		body {
			background: linear-gradient(135deg, #004528, #2d8b5a, #4ca76a);
			min-height: 100vh;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			margin: 0;
			padding: 20px;
		}
		
		.container {
			max-width: 600px;
			margin: 0 auto;
			padding: 20px;
		}
		
		.page-title {
			text-align: center;
			color: #fff;
			font-size: 2.5em;
			margin-bottom: 30px;
			text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
			font-weight: 300;
		}
		
		.profile-info {
			background: rgba(255, 255, 255, 0.1);
			backdrop-filter: blur(10px);
			border-radius: 15px;
			padding: 20px;
			text-align: center;
			margin-bottom: 30px;
			border: 1px solid rgba(255, 255, 255, 0.2);
		}
		
		.welcome-text {
			color: #e8f5e8;
			font-size: 1.2em;
			margin-bottom: 10px;
		}
		
		.username {
			color: #fff;
			font-size: 1.5em;
			margin: 0;
			font-weight: 600;
		}
		
		.edit-form {
			background: rgba(255, 255, 255, 0.95);
			backdrop-filter: blur(15px);
			border-radius: 20px;
			padding: 40px;
			box-shadow: 0 20px 40px rgba(0,0,0,0.2);
			border: 1px solid rgba(255, 255, 255, 0.3);
		}
		
		.form-group {
			margin-bottom: 25px;
			position: relative;
		}
		
		.form-label {
			display: block;
			color: #2c3e50;
			font-size: 1.1em;
			font-weight: 600;
			margin-bottom: 8px;
			text-transform: capitalize;
			position: relative;
			padding-left: 30px;
		}
		
		.form-label::before {
			position: absolute;
			left: 0;
			top: 50%;
			transform: translateY(-50%);
			font-size: 1.2em;
		}
		
		.form-label[data-field="id"]::before { content: "🆔"; }
		.form-label[data-field="name"]::before { content: "👤"; }
		.form-label[data-field="dob"]::before { content: "🎂"; }
		.form-label[data-field="password"]::before { content: "🔒"; }
		.form-label[data-field="interest"]::before { content: "💡"; }
		.form-label[data-field="location"]::before { content: "📍"; }
		.form-label[data-field="contact"]::before { content: "📞"; }
		
		.form-control {
			width: 100%;
			height: 50px;
			padding: 12px 16px;
			border: 2px solid #e1e8ed;
			border-radius: 12px;
			font-size: 1em;
			font-family: inherit;
			transition: all 0.3s ease;
			background: rgba(255, 255, 255, 0.9);
			color: #2c3e50;
		}
		
		.form-control:focus {
			outline: none;
			border-color: #4CAF50;
			box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
			background: rgba(255, 255, 255, 1);
			transform: translateY(-2px);
		}
		
		.form-control:hover {
			border-color: #c1c8cd;
			background: rgba(255, 255, 255, 1);
		}
		
		.save-button {
			background: linear-gradient(135deg, #4CAF50, #45a049);
			color: white;
			border: none;
			padding: 15px 40px;
			font-size: 1.1em;
			font-weight: 600;
			border-radius: 25px;
			cursor: pointer;
			transition: all 0.3s ease;
			box-shadow: 0 8px 25px rgba(76, 175, 80, 0.3);
			position: relative;
			overflow: hidden;
			display: block;
			margin: 30px auto 0;
			min-width: 160px;
		}
		
		.save-button::before {
			content: '';
			position: absolute;
			top: 0;
			left: -100%;
			width: 100%;
			height: 100%;
			background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
			transition: left 0.5s;
		}
		
		.save-button:hover::before {
			left: 100%;
		}
		
		.save-button:hover {
			transform: translateY(-3px);
			box-shadow: 0 12px 35px rgba(76, 175, 80, 0.4);
			background: linear-gradient(135deg, #45a049, #4CAF50);
		}
		
		.save-button:active {
			transform: translateY(-1px);
		}
		
		.form-row {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 20px;
		}
		
		@media (max-width: 768px) {
			.container {
				padding: 10px;
			}
			
			.edit-form {
				padding: 25px;
				border-radius: 15px;
			}
			
			.page-title {
				font-size: 2em;
			}
			
			.form-row {
				grid-template-columns: 1fr;
				gap: 15px;
			}
			
			.form-control {
				height: 45px;
			}
		}
		
		/* Loading animation for form submission */
		.loading .save-button {
			background: #ccc;
			cursor: not-allowed;
		}
		
		.loading .save-button::after {
			content: '';
			position: absolute;
			width: 20px;
			height: 20px;
			margin: auto;
			border: 2px solid transparent;
			border-top-color: #ffffff;
			border-radius: 50%;
			animation: spin 1s linear infinite;
		}
		
		@keyframes spin {
			0% { transform: rotate(0deg); }
			100% { transform: rotate(360deg); }
		}
		
		/* Input validation styles */
		.form-control:invalid {
			border-color: #e74c3c;
		}
		
		.form-control:valid {
			border-color: #27ae60;
		}
		
		/* Floating label effect */
		.form-group {
			position: relative;
		}
		
		.form-control:focus + .floating-label,
		.form-control:not(:placeholder-shown) + .floating-label {
			transform: translateY(-25px) scale(0.8);
			color: #4CAF50;
		}
		
		/* Enhanced background pattern */
		body::before {
			content: '';
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
						radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
						radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.3) 0%, transparent 50%);
			z-index: -1;
			animation: backgroundMove 20s ease-in-out infinite;
		}
		
		@keyframes backgroundMove {
			0%, 100% { opacity: 0.3; }
			50% { opacity: 0.5; }
		}
	</style>
</head>
<body>
	<div class="container">
		<h2 class="page-title">Edit Information</h2>
		
		<?php
			$sql = "SELECT * FROM Volunteer WHERE volunteer_id='$_SESSION[login_user]'";
			$result = pg_query($db,$sql) or die (pg_last_error());
		
			while ($row = pg_fetch_assoc($result)) 
			{
				$volunteer_id=$row['volunteer_id'];
				$name=$row['name'];
				$date_of_birth=$row['date_of_birth'];
				$password=$row['password'];
				$interest=$row['interest'];
				$location=$row['location'];
				$contact=$row['contact'];
			}
		?>

		<div class="profile-info">
			<div class="welcome-text">Welcome,</div>	
			<h4 class="username"><?php echo $_SESSION['login_user']; ?></h4>
		</div>
		
		<div class="edit-form">
			<form action="" method="post" enctype="multipart/form-data">
				<!--<input class="form-control" type="file" name="file">-->

				<div class="form-group">
					<label class="form-label" data-field="id"><b>Volunteer ID:</b></label>
					<input class="form-control" type="text" name="volunteer_id" value="<?php echo $volunteer_id; ?>" placeholder="Enter volunteer ID">
				</div>

				<div class="form-group">
					<label class="form-label" data-field="name"><b>Name:</b></label>
					<input class="form-control" type="text" name="name" value="<?php echo $name; ?>" placeholder="Enter your full name">
				</div>

				<div class="form-group">
					<label class="form-label" data-field="dob"><b>Date of Birth:</b></label>
					<input class="form-control" type="text" name="Date_of_Birth" value="<?php echo $date_of_birth; ?>" placeholder="YYYY-MM-DD">
				</div>

				<div class="form-group">
					<label class="form-label" data-field="password"><b>Password:</b></label>
					<input class="form-control" type="text" name="password" value="<?php echo $password; ?>" placeholder="Enter password">
				</div>

				<div class="form-group">
					<label class="form-label" data-field="interest"><b>Interest:</b></label>
					<input class="form-control" type="text" name="Interest" value="<?php echo $interest; ?>" placeholder="Your interests">
				</div>

				<div class="form-row">
					<div class="form-group">
						<label class="form-label" data-field="location"><b>Location:</b></label>
						<input class="form-control" type="text" name="Location" value="<?php echo $location; ?>" placeholder="Your location">
					</div>
					
					<div class="form-group">
						<label class="form-label" data-field="contact"><b>Contact:</b></label>
						<input class="form-control" type="text" name="Contact" value="<?php echo $contact; ?>" placeholder="Phone number">
					</div>
				</div>

				<button class="save-button btn btn-default" type="submit" name="submit">
					<i class="fas fa-save"></i> Save Changes
				</button>
			</form>
		</div>
	</div>

	<?php 
		if(isset($_POST['submit']))
		{
			/*move_uploaded_file($_FILES['file']['tmp_name'],"images/".$_FILES['file']['name']);*/

			$Volunteer_ID=$_POST['volunteer_id'];
			$Name=$_POST['name'];
			$Date_of_Birth=$_POST['date_of_birth'];
			$password=$_POST['password'];
			$Interest=$_POST['interest'];
			$Location=$_POST['location'];
			$Contact=$_POST['contact'];
			/*$pic=$_FILES['file']['name'];*/

			$sql1= "UPDATE Volunteer SET  volunteer_id='$volunteer_id', Name='$name', date_of_birth='$date_of_birth', password='$password', interest='$interest', Location='$location', Contact='$contact' WHERE volunteer_id='".$_SESSION['login_user']."';";
			echo $sql1;
			if(pg_query($db,$sql1))
			{
				?>
					<script type="text/javascript">
						alert("Saved Successfully.");
						window.location="Volunteer.php";
					</script>
				<?php
			}
		}
	?>

	<script>
		// Add loading state to form submission
		document.querySelector('form').addEventListener('submit', function() {
			document.body.classList.add('loading');
			document.querySelector('.save-button').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
		});
		
		// Add smooth focus transitions
		document.querySelectorAll('.form-control').forEach(input => {
			input.addEventListener('focus', function() {
				this.parentElement.classList.add('focused');
			});
			
			input.addEventListener('blur', function() {
				this.parentElement.classList.remove('focused');
			});
		});
	</script>
</body>
</html>