<?php
$currentTheme = $_COOKIE['theme']; // dark || light
?>
<!DOCTYPE html>
<html lang='en'>
<head>
	<title>Login</title>
	<link rel="stylesheet" href="./assets/css/<?php echo $currentTheme ?>.css">
</head>
<body>
	<h2>Login</h2>
	<form action="../controller/loginController.php" method="post">
		Email: <input type="email" id="email" name="email">
		<br>
		Password: <input type="password" id="password" name="pass">
		<br>
		<br>
		<input type="submit" value="Login">
	</form>	
	<a href="../controller/themeController.php?currentPage=login">Switch to <?php echo $currentTheme === "light" ? "dark" : "light" ?> mode</a>
</body>
</html>