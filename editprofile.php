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
	
	
	if (isset($_POST['regbtn'])) {
		if(empty($_POST['unm'])) {
			$msg.="Name is required<br>";
		}else{
			$name=vld_input($_POST['unm']);
			// check if name only contains letters and whitespace
			if(!preg_match("/^[a-zA-Z-' ]*$/",$name)){
				$msg.="Only letters and white space allowed in name<br>";
			}
		}
		if(empty($_POST['mob'])) {
			$msg.="Mobile is required<br>";
		}else{
			$mobile=vld_input($_POST['mob']);
			// check if name only contains letters and whitespace
			if(!preg_match("/^[0-9]*$/",$mobile)){
				$msg.="Only digits allowed in mobile<br>";
			}else{
				if( strlen($mobile)!=10 ){
					$msg.="Only 10 digits allowed in mobile<br>";
				}
			}
		}
		if(empty($_POST['city'])) {
			$msg.="City is required<br>";
		}else{
			$city=vld_input($_POST['city']);
			// check if City only contains letters and whitespace
			if(!preg_match("/^[a-zA-Z-' ]*$/",$city)){
				$msg.="Only letters and white space allowed in City<br>";
			}
		}
		if( $msg=="" ){
			$sql = "UPDATE`users` SET `name`='$name', `mobile`='$mobile', `city`='$city' WHERE `userid`='$usersessid'";
			if(mysqli_query($conn, $sql)) {
				$msg="Profile UPDATED successfully";
			} else {
				echo "Error: " . $sql . "<br>" . mysqli_error($conn);
			}
		}
	}
	
	
	if (isset($_POST['uplbtn'])) {
		//print_r($_FILES);
		$name=$_FILES['pic']['name'];
		$type=$_FILES['pic']['type'];
		$tmp_name=$_FILES['pic']['tmp_name'];
		$error=$_FILES['pic']['error'];
		$size=$_FILES['pic']['size'];
		if( empty($name)) {
			$msg.="File is required<br>";
		}
		if( $error!=0 ) {
			$msg.="Server Error<br>";
		}
		if( $msg=="" ){
			$arr=explode(".",$name);
			$ext=strtolower( end( $arr )  );
			$allowedExt=array("jpg","jpeg","png");
			if( in_array($ext,$allowedExt) ){
				if( ($size/1024)<200 ){
					$path='upl/'.time().$name;
					if( move_uploaded_file($tmp_name,$path) ){
						$sql = "UPDATE `users` SET `propic`='$path' WHERE `userid`='$usersessid';";
						if(mysqli_query($conn, $sql)) {
							$msg="Propic Updated successfully";
						} else {
							echo "Error: " . $sql . "<br>" . mysqli_error($conn);
						}
					}else{
						$msg.="Server Error";
					}
				}else{
					$msg.="File Size should be less than 200KB";
				}
			}else{
				$msg.="Plz Enter Valid Format";
			}
		}
	}
	$sql = "SELECT * FROM `users` WHERE `userid`='$usersessid'";
	$result=mysqli_query($conn, $sql);
	$row=mysqli_fetch_assoc($result);
	?>
	
	
	<?php include('header.php'); ?>
			
			<!---------Menu End------------------------------->
			
			<section id="home" style="background:linear-gradient(135deg, #3b155f, #6a1b9a);">
				<div class="container py-5">
					<div class="row">
						<div class="col-md-12">
							<p><?php echo $msg; ?></p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="widget" style="background:linear-gradient(135deg, #3b155f, #6a1b9a);">
								<div class="d-flex justify-content-center">
									<div class="image_outer_container">
										<div class="green_icon"></div>
										<div class="image_inner_container">
											<img src="<?php echo $row['propic']; ?>">
										</div>
									</div>
								</div>
								<button class="btn btn-primary btn-sm btn-block my-2" data-toggle="modal" data-target="#cpmodel">Change ProPic</button>
								<div class="card text-white py-2" style="background:#210053;">
									<div class="card-body">
										<div class="h5" id="jjj"><?php echo $row['name'] ?></div>
										<div class="h7">
											<?php
												$start_date = strtotime($row['dob']);
												$end_date = strtotime( date('Y-m-d') );
												$diff = abs($end_date - $start_date);
												$years = floor($diff / (365*60*60*24));
												echo " $years Years OLD "
											?>
										</div>
										<div class="h7">
											from <?php echo strtoupper($row['city']) ?>
										</div>
									</div>
									<ul class="list-group list-group-flush my-2 py-2">
										<li class="list-group-item" style="background:#210053;">
											<div class="h6 text-muted">Birthday</div>
											<div class="h5">
											<?php
												$timestamp = strtotime($row['dob']);
												echo $formatted_date = date("d M", $timestamp);
											?>
											</div>
										</li>
										<li class="list-group-item" style="background:#210053;">
											<div class="h6 text-muted">Mobile</div>
											<div class="h5"><?php echo $row['mobile'] ?></div>
										</li>
										<li class="list-group-item" style="background:#210053;">
											<div class="h6 text-muted">Email</div>
											<div class="h5"><?php echo $row['email'] ?></div>
										</li>
										<li class="list-group-item">
											<a href="editprofile.php" class="btn btn-info btn-block">Edit Profile</a>
										</li>
										<li class="list-group-item">
											<a href="changepassword.php" class="btn btn-warning btn-block">Change Password</a>
										</li>
										<li class="list-group-item">
											<a href="logout.php" class="btn btn-danger btn-block">Logout</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="col-md-8 gedf-main" style="background:linear-gradient(135deg, #3b155f, #6a1b9a);">
							
							<div class="m-2 p-5 text-white " style="box-shadow:0px 0px 1px 0px red; background:#210053;">
								<h4 style="text-align:center;">Edit Profile</h4>
								<form class="needs-validation" method="post" novalidate>
								  <div class="form-row">
									<div class="col-md-12 mb-5">
									  <input type="text" name="unm" value="<?php echo $row['name'] ?>" class="form-control" id="unm" placeholder="Full Name"  pattern="[A-Za-z ]{1,15}" title="Username should only contains alphabates e.g. john" required>
									  <div class="valid-feedback">
										Looks good name!
									  </div>
									  <div class="invalid-feedback">
										Name in alphabates only.
									  </div>
									</div>
									<div class="col-md-12 mb-5">
									  <input type="text" value="<?php echo $row['mobile'] ?>" name="mob" class="form-control" id="mob" placeholder="Mobile Number"  pattern="[0-9]{10,10}" title="Mobile should contains Digits Only" required>
									  <div class="valid-feedback">
										Looks good Mobile!
									  </div>
									  <div class="invalid-feedback">
										Mobile in Digits only.
									  </div>
									</div>
								  </div>
									<div class="form-row">
										<div class="col-md-12 mb-5">
											<input type="text" name="city" class="form-control" id="validationCustom03" placeholder="City" value="<?php echo $row['city'] ?>" required>
											<div class="valid-feedback">
												Looks good City!
											</div>
											<div class="invalid-feedback">
												Please provide a valid City.
											</div>
										</div>
									</div>
									
									
								  <input class="btn btn-primary btn-lg" type="submit" name="regbtn" value="UPDATE NOW">
								</form>
							</div>
							
						</div>
					</div>
				</div>
			</section>
			

	<?php include('footer.php'); ?>