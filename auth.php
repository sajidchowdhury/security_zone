<?php
//Start session

if(!isset($_SESSION)){
	session_start();
	
}


date_default_timezone_set('Asia/Dhaka');

//Check whether the session variable SESS_MEMBER_ID is present or not
if(!isset($_SESSION['SECURITYZONE_SESS_MEMBER_ID'])) {
	// root-absolute path: a relative one lands on e.g. /sales/Local-Purchase/login/logout
	// (404) when the guard fires on a nested pretty URL
	header("location: /login/logout");
	exit();
}

