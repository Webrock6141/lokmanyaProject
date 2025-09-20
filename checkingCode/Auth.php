<?php	
	//common files 11-05-2024
	//Start session
	session_start();
	
	//Check whether the session variable $_SESSION['SESS_USER_ID'] is present or not
	if(!isset($_SESSION['SESS_USER_ID']) || (trim($_SESSION['SESS_USER_ID']) == '')) {
		header("location: access-denied.php");
		exit();
	}
?>
