<!DOCTYPE html>
<html lang="en">

<head>
	<title>Login</title>
	<?php include('component/head.php'); ?>
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
	<!--===============================================================================================-->

</head>

<body>

	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100 p-t-30 p-b-50">
				<div class="logo-area">
					<center> <a href="index.php">
							<img style="width:25%;" src="img/haluan.png" alt="" />
						</a> </center>
				</div>
				<span class="login100-form-title p-b-41">
					Login
				</span>
				<?php

				if (isset($_GET['pesan'])) {
					if ($_GET['pesan'] == "GAGAL") {
						echo "LOGIN GAGAL! username atau password salah!";
					} else if ($_GET['pesan'] == "LOGOUT") {
						echo "Anda Telah Logout";
					} else if ($_GET['pesan'] == "BELUM") {
						echo "Anda Harus Login";
					}
				}

				?>
				<form class="login100-form validate-form p-b-33 p-t-5" method="POST" action="login_proses.php">


					<div class="wrap-input100 validate-input" data-validate="Enter username">
						<input class="input100" type="text" name="username" placeholder="User name">
						<span class="focus-input100" data-placeholder="&#xe82a;"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Enter password">
						<input class="input100" type="password" name="password" placeholder="Password">
						<span class="focus-input100" data-placeholder="&#xe80f;"></span>
					</div>

					<div class="container-login100-form-btn m-t-32">
						<button class="login100-form-btn">
							Login
						</button>
					</div>


				</form>
			</div>
		</div>
	</div>


	<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/countdowntime/countdowntime.js"></script>
	<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>

</html>