<?php 
function vld_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES);
    return $data;
}
function validateDate($dateString, $format = 'Y-m-d') {
    $date = DateTime::createFromFormat($format, $dateString);
    // Check if the DateTime object was created and if the formatted date matches the original string
    return $date && $date->format($format) === $dateString;
}
function userinfo($conn,$uid){
	$sql = "SELECT name,propic FROM `users` WHERE `userid`='$uid'";
	$result=mysqli_query($conn, $sql);
	$row=mysqli_fetch_assoc($result);
	return $row;
}
function timeAgo($datetime) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $units = ['y' => 'year', 'm' => 'month', 'w' => 'week', 'd' => 'day', 'h' => 'hour', 'i' => 'minute', 's' => 'second'];
    foreach ($units as $key => $unit) {
        if ($diff->$key) return $diff->$key . ' ' . $unit . ($diff->$key > 1 ? 's' : '') . ' ago';
    }
    return 'just now';
}
?>