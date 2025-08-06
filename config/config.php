<?php session_start();
$time_offset = date_default_timezone_set('Asia/Kolkata');
$servername = "localhost";
$username = "rps_strip";
$password = "highflyer2016@";

try {
    $conn = new PDO("mysql:host=localhost;dbname=rps_strip", $username, $password);
	$conn->exec("SET CHARACTER SET utf8");
	$conn->exec("SET time_zone='Asia/Kolkata'");
	//array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET time_zone = \'+05:30\'');
	

//$conn->query("SET time_zone='$time_offset';");
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connected successfully";
    }
catch(PDOException $e)
    {
    echo "Connection failed: " . $e->getMessage();
    }
    
/*==============dbh==================== */
?>