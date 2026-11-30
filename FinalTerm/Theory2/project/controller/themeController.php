<?php
$currentPage = $_GET['currentPage'];

$currentTheme = $_COOKIE['theme'];
if($currentTheme === "light") {
	$oppositeTheme = "dark";
} else {
	$oppositeTheme = "light";
}

// change theme
setcookie("theme", $oppositeTheme, time()+3600*24*30, "/");


header("Location: ../view/$currentPage.php");