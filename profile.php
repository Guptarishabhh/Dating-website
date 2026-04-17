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
	
	
	
	if (isset($_POST['postbtn'])) {
		if(empty($_POST['postcontent'])) {
			$msg.="postcontent is required<br>";
		}else{
			$postcontent=vld_input($_POST['postcontent']);
		}
		if( $msg=="" ){
			$dt=date('Y-m-d H:i:s');
			$sql = "INSERT INTO `posts` (`postcontent`, `userid`, `dt`) VALUES ('$postcontent', '$usersessid', '$dt');";
			if(mysqli_query($conn, $sql)) {
				$msg="Posted successfully";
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
	if( isset($_GET['profileid']) ){
		if( empty($_GET['profileid']) ) {
			$msg.="profileid is required<br>";
		}else{
			$profileid=vld_input($_GET['profileid']);
		}
		if( $msg=="" ){
			$sqlpr = "SELECT * FROM `users` WHERE `userid`='$profileid';";
			$resultpr=mysqli_query($conn, $sqlpr);
			$numpr=mysqli_num_rows($resultpr);
			if($numpr==1){
				$rowpr=mysqli_fetch_assoc($resultpr);
			}else{
				$rowpr=$row;
			}
		}
	}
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
											<img src="<?php echo $rowpr['propic']; ?>">
										</div>
									</div>
								</div>
								<div class="card text-white py-2" style="background:#210053;">
									<div class="card-body">
										<div class="h5" id="jjj"><?php echo $rowpr['name'] ?></div>
										<div class="h7">
											<?php
												$start_date = strtotime($rowpr['dob']);
												$end_date = strtotime( date('Y-m-d') );
												$diff = abs($end_date - $start_date);
												$years = floor($diff / (365*60*60*24));
												echo " $years Years OLD "
											?>
										</div>
										<div class="h7">
											from <?php echo strtoupper($rowpr['city']) ?>
										</div>
									</div>
									<ul class="list-group list-group-flush my-2 py-2">
										<li class="list-group-item" style="background:#210053;">
											<div class="h6 text-muted">Birthday</div>
											<div class="h5">
											<?php
												$timestamp = strtotime($rowpr['dob']);
												echo $formatted_date = date("d M", $timestamp);
											?>
											</div>
										</li>
										<li class="list-group-item" style="background:#210053;">
											<div class="h6 text-muted">Mobile</div>
											<div class="h5"><?php echo $rowpr['mobile'] ?></div>
										</li>
										<li class="list-group-item" style="background:#210053;">
											<div class="h6 text-muted">Email</div>
											<div class="h5"><?php echo $rowpr['email'] ?></div>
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
							<!--- \\\\\\\Post-->
							<form method="post" class="needs-validation" novalidate>
								<div class="card gedf-card text-white" style="background:#210053;">
									<div class="card-header">
										<ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="posts-tab" data-toggle="tab" href="#posts" role="tab" aria-controls="posts" aria-selected="true">Make
													a publication</a>
											</li>
											<li class="nav-item">
											<a class="nav-link" id="images-tab" data-toggle="tab" role="tab" aria-controls="images" aria-selected="false" href="#images">Images</a>
											</li>
										</ul>
									</div>
									<div class="card-body">
										<div class="tab-content" id="myTabContent">
											<div class="tab-pane fade show active" id="posts" role="tabpanel" aria-labelledby="posts-tab">
												<div class="form-group">
													<label class="sr-only" for="message">post</label>
													<textarea class="form-control" id="message" name="postcontent" rows="3" placeholder="What are you thinking?"></textarea>
												</div>
											</div>
											<div class="tab-pane fade" id="images" role="tabpanel" aria-labelledby="images-tab">
												<div class="form-group">
													<div class="custom-file">
														<input type="file" class="custom-file-input" id="customFile">
														<label class="custom-file-label" for="customFile">Upload image</label>
													</div>
												</div>
												<div class="py-4"></div>
											</div>
										</div>
										<div class="btn-toolbar justify-content-between">
											<div class="btn-group">
												<input type="submit" name="postbtn" value="POST NOW" class="btn btn-primary">
											</div>
												<div class="btn-group">
													<button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
														aria-expanded="false">
														<i class="fa fa-globe"></i> Public
													</button>
													<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
														<a class="dropdown-item" href="#"><i class="fa fa-globe"></i> Public</a>
														<a class="dropdown-item" href="#"><i class="fa fa-users"></i> Friends</a>
														<a class="dropdown-item" href="#"><i class="fa fa-user"></i> Just me</a>
													</div>
												</div>
										</div>
									</div>
								</div>
							</form>
							<!-- Post /////-->
							<div id="allposts">
								<!--- \\\\\\\Post-->
									<?php 
									$sqlp = "SELECT * FROM `posts` WHERE `userid`=".$rowpr['userid']." ORDER BY dt DESC";
									$resultp=mysqli_query($conn, $sqlp);
									while( $rowp=mysqli_fetch_assoc($resultp) ){
									?>
									<div class="card gedf-card my-2 text-white" style="background:#210053;">
										<div class="card-header">
											<div class="d-flex justify-content-between align-items-center">
												<?php 
												$arr=userinfo($conn,$rowp['userid'])
												?>
												<div class="d-flex justify-content-between align-items-center">
													<div class="mr-2">
														<img class="rounded-circle" width="45" src="<?php echo $arr['propic'] ?>" alt="">
													</div>
													<div class="ml-2">
														<div class="h5 m-0"><?php echo $arr['name'] ?></div>
														<div class="h7 text-muted">
															<?php echo timeAgo($rowp['dt']) ?>
														</div>
													</div>
												</div>
												<div>
													<div class="dropdown">
														<button class="btn btn-link dropdown-toggle" type="button" id="gedf-drop1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
															<i class="fa fa-ellipsis-h"></i>
														</button>
													</div>
												</div>
											</div>

										</div>
										<div class="card-body">
											<p class="card-text">
												<?php echo $rowp['postcontent'] ?>
											</p>
										</div>
										<div class="card-footer">
											<a href="#" class="card-link"><i class="fa fa-gittip"></i> Like</a>
											<a href="#" class="card-link"><i class="fa fa-comment"></i> Comment</a>
										<?php if($rowp['userid']==$usersessid){ ?>
											<a href="delete.php?postid=<?php echo $rowp['postid']; ?>" class="card-link" onclick="return confirm('are u sure u wwant to delete');"><i class="fa fa-mail-forward"></i> DELETE</a>	
										<?php } ?>
										</div>
									</div>
									<?php } ?>
									<!-- Post /////-->
							</div>
						</div>
					</div>
				</div>
			</section>
			

	<?php include('footer.php'); ?>