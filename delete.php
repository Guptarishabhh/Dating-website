<?php
	include('config.php');
	include('fun.php');
	//echo $_COOKIE['favcolor'];
	//print_r($_COOKIE);
	
	//print_r( $_SESSION );
	if( isset( $_COOKIE['cookuserid'] ) ){
		$_SESSION['usersessid']=$_COOKIE['cookuserid'];
	}
	if( !(isset($_SESSION['usersessid'])) ){
		header('Location: index.php');
	}
	$usersessid=$_SESSION['usersessid'];
	
	
	if (isset($_GET['postid'])) {
		if(empty($_GET['postid'])) {
			$msg.="postid is required<br>";
		}else{
			$postid=vld_input($_GET['postid']);
		}
		if( $msg=="" ){
			$sql = "DELETE FROM `posts` WHERE `postid`='$postid' AND `userid`='$usersessid';";
			if(mysqli_query($conn, $sql)) {
				header('Location: home.php');
			} else {
				echo "Error: " . $sql . "<br>" . mysqli_error($conn);
			}
		}
	}
?>