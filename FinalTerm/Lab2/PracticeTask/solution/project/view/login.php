<!DOCTYPE html>
<html lang='en'>
<head>
	<title>Login</title>
</head>
<body>
	<h2>Login</h2>
	<?php
	if (isset($_GET['error'])) {
		if ($_GET['error'] === "empty") {
			echo "<p style='color:red'>Email and password cannot be empty</p>";
		} else {
			echo "<p style='color:red'>Invalid email or password</p>";
		}
	}
	?>
	<form action="../controller/loginController.php" method="post">
		Email: <input type="email" id="email" name="email">
		<br>
		Password: <input type="password" id="password" name="pass">
		<br>
		<br>
		<input type="submit" value="Login">
	</form>
</body>
</html>
