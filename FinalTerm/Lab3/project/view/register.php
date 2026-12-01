<?php
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
	if ($_SESSION['role'] === 'student') {
		header("Location: ./student/dashboard.php");
	} else if ($_SESSION['role'] === 'employee') {
		header("Location: ./employee/dashboard.php");
	}
}
$currentTheme = $_COOKIE['theme']; // dark || light
?>
<!DOCTYPE html>
<html lang='en'>
<head>
	<title>Create Account</title>
	<link rel="stylesheet" href="./assets/css/<?php echo $currentTheme ?>.css">
</head>
<body>
	<h2>Create Account</h2>
	<form action="../controller/registerController.php" method="post">
		Name: <input type="text" id="name" name="name" require>
		<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['name_error']) ? $_SESSION['name_error'] : ""; ?></span>
		<br>
		Email: <input type="email" id="email" name="email">
		<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['email_error']) ? $_SESSION['email_error'] : ""; ?></span>
		<br>
		Role: <select name="role" id="role">
			<option value="student">Student</option>
			<option value="employee">Employee</option>
		</select>
		<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['role_error']) ? $_SESSION['role_error'] : ""; ?></span>
		<br>
		Password: <input type="password" id="password" name="pass">
		<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['password_error']) ? $_SESSION['password_error'] : ""; ?></span>
		<br>
		Confirm Password: <input type="password" id="confirm_password" name="confirm_pass">
		<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['confirm_password_error']) ? $_SESSION['confirm_password_error'] : ""; ?></span>
		<br>
		<br>
		<input type="submit" value="Create Account">
	</form>	
	<br>
	<br>
	<a href="../controller/themeController.php?currentPage=login">Switch to <?php echo $currentTheme === "light" ? "dark" : "light" ?> mode</a>
	<!-- show logout success messsage -->
</body>
</html>