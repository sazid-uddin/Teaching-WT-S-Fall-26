<?php

class DBConn {
	// DB connection needs 4 parameter
	private $host = "localhost"; // or ip address of server
	private $username = "root";
	private $password = "";
	private $db_name = "wts"; // or your project's db name
	// optionally: Port number by default 3306

	function connect() {
		$conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
		if($conn->connect_error) {
			die("Connection failed: " . $conn->connect_error);
		}
		return $conn;
	}
}