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
	
	if (isset($_POST['postcontent'])) {
		if(empty($_POST['postcontent'])) {
			$msg.="postcontent is required<br>";
		}else{
			$postcontent=vld_input($_POST['postcontent']);
		}
		if( $msg=="" ){
			
			$dt=date('Y-m-d H:i:s');
			$sql = "INSERT INTO `posts` (`postcontent`, `userid`, `dt`) VALUES ('$postcontent', '$usersessid', '$dt');";
			if(mysqli_query($conn, $sql)) {
				$lastId = mysqli_insert_id($conn);
				?>
				<div class="card gedf-card my-2 text-white" style="background:#210053;">
					<div class="card-header">
						<div class="d-flex justify-content-between align-items-center">
							<?php 
							$arr=userinfo($conn,$usersessid);
							?>
							<div class="d-flex justify-content-between align-items-center">
								<div class="mr-2">
									<img class="rounded-circle" width="45" src="<?php echo $arr['propic'] ?>" alt="">
								</div>
								<div class="ml-2">
									<div class="h5 m-0"><?php echo $arr['name'] ?></div>
									<div class="h7 text-muted">
										<?php echo timeAgo($dt); ?>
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
							<?php echo $postcontent; ?>
						</p>
					</div>
					<div class="card-footer">
						<a href="#" class="card-link"><i class="fa fa-gittip"></i> Like</a>
						<a href="#" class="card-link"><i class="fa fa-comment"></i> Comment</a>
						<a href="delete.php?postid=<?php echo $lastId; ?>" class="card-link" onclick="return confirm('are u sure u wwant to delete');"><i class="fa fa-mail-forward"></i> DELETE</a>	
					</div>
				</div>
			<?php } else {
				echo "Error: " . $sql . "<br>" . mysqli_error($conn);
			}
		}
	}
	
	if (isset($_POST['searchtermwa'])) {
		if(empty($_POST['searchtermwa'])) {
			$msg.="searchterm is required<br>";
		}else{
			$searchterm=vld_input($_POST['searchtermwa']);
		}
		if( $msg=="" ){
			$sql = "SELECT userid,name,propic FROM `users` WHERE name LIKE '%$searchterm%';";
			$result=mysqli_query($conn, $sql);
			$num=mysqli_num_rows($result);
			if($num>0){
				while( $row=mysqli_fetch_assoc($result) ){ ?>
					<li>
						<a href="profile.php?profileid=<?php echo $row['userid']; ?>">
							<img src="<?php echo $row['propic']; ?>" height="40" />
							<?php echo $row['name']; ?>
						</a>
					</li>
			<?php	}
			} else {
				echo "<li>No Result Found</li>";
			}
		}
	}
	?>