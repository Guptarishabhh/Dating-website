<?php
include('config.php');
include('fun.php');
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
	if(empty($_POST['email'])) {
		$msg.="email is required<br>";
	}else{
		$email=vld_input($_POST['email']);
		// check if email address is well-performed
		if(!filter_var($email,FILTER_VALIDATE_EMAIL)) {
			$msg.="invalid email format<br>";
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
	if(empty($_POST['dob'])) {
		$msg.="DOB is required<br>";
	}else{
		$dob=vld_input($_POST['dob']);
		if(validateDate($dob)) {
			//echo "Valid date format (dd/mm/yyyy)";
		}else{
			$msg.="DOB Format is Invalid<br>";
		}
	}
	if(empty($_POST['pwd'])) {
		$msg.="pwd is required<br>";
	}else{
		$pwd=vld_input($_POST['pwd']);
	}
	
	if(empty($_POST['gender'])) {
		$msg.="gender is required<br>";
	}else{
		$gender=vld_input($_POST['gender']);
	}
	if( $msg=="" ){
		$dor=date('Y-m-d');
		$sql = "INSERT INTO `users` (`name`, `email`, `mobile`, `city`, `dob`, `pwd`, `gender`, `dor`) VALUES ('$name', '$email', '$mobile', '$city', '$dob', '$pwd', '$gender', '$dor');";
		if(mysqli_query($conn, $sql)) {
			$msg="Registered successfully";
		} else {
			echo "Error: " . $sql . "<br>" . mysqli_error($conn);
		}
	}
}


if (isset($_POST['logbtn'])) {
	if(empty($_POST['eml'])) {
		$msg.="email is required<br>";
	}else{
		$email=vld_input($_POST['eml']);
		// check if email address is well-performed
		if(!filter_var($email,FILTER_VALIDATE_EMAIL)) {
			$msg.="invalid email format<br>";
		}
	}
	if(empty($_POST['pwd'])) {
		$msg.="pwd is required<br>";
	}else{
		$pwd=vld_input($_POST['pwd']);
	}
	if( $msg=="" ){
		$sql = "SELECT * FROM `users` WHERE `email`='$email' AND `pwd`='$pwd';";
		$result=mysqli_query($conn, $sql);
		$num=mysqli_num_rows($result);
		if($num==1){
			$msg="Login successfully";
			$row=mysqli_fetch_assoc($result);
			if( isset($_POST['rem_me']) ){
				setcookie( "cookuserid",$row['userid'],time()+60 );
			}
			$_SESSION['usersessid']=$row['userid'];
			header('Location: home.php');
		}else{
			$msg='Email/Password is incorrect';
		}
	}
	
}
	
?>


<!doctype html>
<html lang="en">
	<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="css/bootstrap.min.css">
		<link rel="stylesheet" href="css/main.css">

		<title>1</title>
	</head>
	<body>
	<header>
		<div class="bg-dark text-light py-2 small">
			<div class="container d-flex justify-content-between">
				<div>1800000000</div>
				<div>India, Beverly, New York</div>
			</div>
		</div>
		
		<nav class="navbar navbar-expand-lg navbar-dark" id="mynav">
			<div class="container">
			<a href="index.html" class="navbar-brand logo">
				<img src="images/logo.png" alt="Turulav Logo">
			</a>
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="navbarSupportedContent">
					<ul class="navbar-nav ml-auto">
						<li class="nav-item active">
							<a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-link  dropdown-toggle" href="#" data-toggle="dropdown">Features</a>
								 <div class="dropdown-menu">
									<a class="dropdown-item" href="#">All Members</a>
									<a class="dropdown-item" href="home.html">Members Profile</a>
									<a class="dropdown-item" href="#"> Login </a>
									<a class="dropdown-item" href="#">Sign Up</a>
								</div>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#">community</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#">Blog</a>
						</li>
						<li class="nav-item" id="alogin">
							<a class="nav-link" href="#">Login</a>
						</li>
						<li class="nav-item"id="areg">
							<a class="nav-link" href="#">SignUp</a>
						</li>
					</ul>
						
				</div>
			</div>
		</nav>
		</header>
		
		<!---------Menu End------------------------------->
		
		<div class="bg-dark" style="background:url('images/bg.jpg'); background-position:100% 100%;">
			<div class="container py-5">
				<div class="row">
					<div class="col-md-12">
						<p class="text-center text-white">
							<?php echo $msg; ?>
						</p>
					</div>
				</div>
				<div class="row py-5">
					<div class="col-md-5 text-white">
						<div class="my-4 p-5 " style="box-shadow:0px 0px 1px 0px red; background:#210053;">
							<h4 style="text-align:center;">Login</h4>
							<form action="" method="post" class="needs-validation" novalidate>
									<div class="col-md-12 mb-6 py-3">
									  <input type="email" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Please enter a valid email address (e.g., name@domain.com)" placeholder="Email Address" name="eml" required>
									  <div class="valid-feedback">
										Looks good Email!
									  </div>
									  <div class="invalid-feedback">
										Please provide a valid Email.
									  </div>
									</div>

								<div class="col-md-12 mb-6">
								  <input type="password" name="pwd" class="form-control" id="pwd" placeholder="Enter Password"  required>
								  <div class="valid-feedback">
									Looks good City!
								  </div>
								  <div class="invalid-feedback">
									Please Enter Password.
								  </div>
								</div>
								<div class="form-group form-check m-3">
									<label class="form-check-label">
										<input class="form-check-input" type="checkbox" name="rem_me" value="1"> Remember Me
									</label>
								</div>
								<div class="text-right">
									<a href="#">Forgot Password?</a>
								</div>

								<input type="submit" name="logbtn" class="btn btn-primary btn-block m-3" value="Login">
								<span class="d-block cate pt-10 text-center">
									Don’t Have any Account? <a href="signup.html"> SignUp</a>
								</span>
							</form>
						</div>
					</div>
					<div class="col-md-7">
						<div class="m-2 p-5 text-white " style="box-shadow:0px 0px 1px 0px red; background:#210053;">
							<h4 style="text-align:center;">Register Now</h4>
							<form class="needs-validation" method="post" novalidate>
							  <div class="form-row">
								<div class="col-md-6 mb-3">
								  <input type="text" name="unm" class="form-control" id="unm" placeholder="Full Name"  pattern="[A-Za-z ]{1,15}" title="Username should only contains alphabates e.g. john" required>
								  <div class="valid-feedback">
									Looks good name!
								  </div>
								  <div class="invalid-feedback">
									Name in alphabates only.
								  </div>
								</div>
								<div class="col-md-6 mb-3">
								  <input type="text" name="mob" class="form-control" id="mob" placeholder="Mobile Number"  pattern="[0-9]{10,10}" title="Mobile should contains Digits Only" required>
								  <div class="valid-feedback">
									Looks good Mobile!
								  </div>
								  <div class="invalid-feedback">
									Mobile in Digits only.
								  </div>
								</div>
							  </div>
							    <div class="form-row">
									<div class="col-md-6 mb-3">
										<input type="email" name="email" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Please enter a valid email address (e.g., name@domain.com)" placeholder="Email Address"  required>
										<div class="valid-feedback">
										Looks good Email!
										</div>
										<div class="invalid-feedback">
										Please provide a valid Email.
										</div>
									</div>
									<div class="col-md-6 mb-3">
										<input type="text" name="city" class="form-control" id="validationCustom03" placeholder="City"  required>
										<div class="valid-feedback">
											Looks good City!
										</div>
										<div class="invalid-feedback">
											Please provide a valid City.
										</div>
									</div>
							    </div>
								<div class="form-row">
									<div class="col-md-6 mb-3">
									  <label for="">Date Of Birth</label>
									  <input type="date" name="dob" id="dob" name="dob" pattern="\d{4}-\d{2}-\d{2}" placeholder="yyyy-mm-dd"  title="Enter a date of Birth" required>
									  <div class="valid-feedback">
										Looks good dob!
									  </div>
									  <div class="invalid-feedback">
										Please provide a valid dob.
									  </div>
									</div>
									<div class="col-md-6 mb-3">
									  <input type="password" name="pwd" class="form-control" id="pwd" placeholder="Choose Password"  required>
									  <div class="valid-feedback">
										Looks good City!
									  </div>
									  <div class="invalid-feedback">
										Please choose Password.
									  </div>
									</div>
								</div>
								<div class="form-row">
									<div class="col-md-12 mb-3">
										<div class="form-check form-check-inline">
										  <input class="form-check-input" type="radio" name="gender" id="g1" value="male" required>
										  <label class="form-check-label" for="agreeMarketProfiling1">Male</label>
										</div>
										<div class="form-check form-check-inline">
										  <input class="form-check-input" type="radio" name="gender" id="g2" value="female" required>
										  <label class="form-check-label" for="agreeMarketProfiling2">Female</label>
										  <div class="invalid-feedback" style="margin-left: 1em">Please choose an option</div>
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="form-check">
									  <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required>
									  <label class="form-check-label" for="invalidCheck">
										Agree to terms and conditions
									  </label>
									  <div class="invalid-feedback">
										You must agree before submitting.
									  </div>
									</div>
								</div>
							  <input class="btn btn-primary btn-block custom-btn" type="submit" name="regbtn" value="Register Now">
							  <span class="d-block cate pt-10 py-3 text-center">Are you a member?
								<a href="#">Login</a>
							  </span>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!---------Card start here----------------------->
		<section class="py-5" style="background:rgb(59, 19, 102);">
			<div class="container py-5">
				<div class="row py-4">
					<div class="col-md-12 text-center text-light">
						<p>Meet New People Today!</p> 
						<h3>New Members in London</h3>
					</div>
					<div class="col-md-2">
						<div class="card" id="mem" style="width:100%">
							<img class="card-img-top" src="images/member2.jpeg" alt="Card image" style="width:100%">
							<div class="card-body">
								<h6>Rishabh Gupta</h6>
								<span>Active 1 day ago</span>
							</div>
						</div>
					</div>
					<div class="col-md-2">
						<div class="card" id="mem2" style="width:100%">
							<img class="card-img-top" src="images\member1.jpg" alt="Card image" style="width:100%">
							<div class="card-body">
								<h6>Andrio Guido</h6>
								<span>Active 2 day ago</span>
							</div>
						</div>
					</div>
					<div class="col-md-2">
						<div class="card" id="mem3" style="width:100%">
							<img class="card-img-top" src="images\member3.jpg" alt="Card image" style="width:100%">
							<div class="card-body">
								<h6>Gihan-fernando</h6>
								<span>Active 4 day ago</span>
							</div>
						</div>
					</div>
					<div class="col-md-2">
						<div class="card" style="width:100%">
							<img class="card-img-top" src="images\member4.jpg" alt="Card image" style="width:100%">
							<div class="card-body">
								<h6>Sweet admin</h6>
								<span>Active 7 day ago</span>
							</div>
						</div>
					</div>
					<div class="col-md-2">
						<div class="card" style="width:100%">
							<img class="card-img-top" src="images\member5.jpg" alt="Card image" style="width:100%">
							<div class="card-body">
								<h6>Gyan-Baffour</h6>
								<span>Active 8 day ago</span>
							</div>
						</div>
					</div>
					<div class="col-md-2">
						<div class="card" style="width:100%">
							<img class="card-img-top" src="images\member6.jpg" alt="Card image" style="width:100%">
							<div class="card-body">
								<h6>Zeahra guido</h6>
								<span>Active 7 day ago</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		
		<section class="py-5" style="background:url('images/bg.jpg');">
			<div class="container">
				<div class="row py-5">
					<div class="col-md-12 text-center text-white">
						<p>Meet New People Today!</p> 
						<h2>New Members in London</h2>	
					</div>
						<div class="col-lg-3 col-md-6 mb-4">
							<div class="stat-box py-5" style="background:linear-gradient(135deg, #3b155f, #6a1b9a);">
								<img src="images/icon01.png" alt="">
								<h2>29,991</h2>
								<p>Members in Total</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 mb-4">
							<div class="stat-box py-5" style="background:linear-gradient(135deg, #3b155f, #6a1b9a);">
								<img src="images/icon02.png" alt="">
								<h2>29,991</h2>
								<p>Members in Total</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 mb-4">
							<div class="stat-box py-5" style="background:linear-gradient(135deg, #3b155f, #6a1b9a);">
								<img src="images/icon03.png" alt="">
								<h2>29,991</h2>
								<p>Members in Total</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 mb-4">
							<div class="stat-box py-5" style="background:linear-gradient(135deg, #3b155f, #6a1b9a);">
								<img src="images/icon04.png" alt="">
								<h2>29,991</h2>
								<p>Members in Total</p>
							</div>
						</div>
				</div>
			</div>
		</section>
		
		<section style="background:url('images/download.jpg');">
			<div class="container py-5">
				<div class="row">
					<div class="col-md-12 text-center py-4">
						<h2 class="theme-color" style="color:#df314d;">How Does It Work?</h2>
						<h3>You’re Just 3 Steps Away From A Great Date</h3>
					</div>
					<div class="col-lg-4 col-md-3 mb-4">
						<div class="lab-inner text-center">
							<div class="lab-thumb">
								<div class="thumb-inner">
									<img src="images/01.png" alt="work-img">
									<div class="step">
										<span>step</span>
										<p>01</p>
									</div>
								</div>
							</div>
							<div class="lab-content text-white">
								<h3>Create A Profile</h3>
								<p>Continua actualize ailers through robu
									and sertively concepze standards compliant
									commerce after technica sound.</p>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-3 mb-4">
						<div class="lab-inner text-center">
							<div class="lab-thumb">
								<div class="thumb-inner">
									<img src="images/02.png" alt="work-img">
									<div class="step">
										<span>step</span>
										<p>01</p>
									</div>
								</div>
							</div>
							<div class="lab-content text-white">
								<h3>Create A Profile</h3>
								<p>Continua actualize ailers through robu
									and sertively concepze standards compliant
									commerce after technica sound.</p>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-3 mb-4">
						<div class="lab-inner text-center">
							<div class="lab-thumb">
								<div class="thumb-inner">
									<img src="images/03.png" alt="work-img">
									<div class="step">
										<span>step</span>
										<p>01</p>
									</div>
								</div>
							</div>
							<div class="lab-content text-white">
								<h3>Create A Profile</h3>
								<p>Continua actualize ailers through robu
									and sertively concepze standards compliant
									commerce after technica sound.</p>
							</div>
						</div>
					</div>
				</div>	
			</div>
		</section>
		
		<section class="story-section padding-tb bg-img py-5" style="background: url('images/bgg.jpg');">
        <div class=" container py-5">
            <div class="section-header text-center">
                <h4>Love in Faith Success Stories</h4>
                <h2>Sweet Stories From Our Lovers</h2>
            </div>
            <div class="section-wrapper py-2">
                <div class="row justify-content-center g-4">
                    <div id="b1" class="col-lg-4 col-md-6 col-12 py-2" style="background:#391965;">
                        <div class="story-item lab-item">
                            <div class="lab-inner">
							
                                <div class="lab-thumb" style="overflow:hidden;">
                                    <img id="img1" src="images/story01.jpg" alt="img">
                                </div>
                                <div  class="lab-content text-white">
                                    <h4 id="he1">Image Post Formate</h4>
                                    <p>Seamlesly evolve unique web-readiness with
                                        Collabors atively fabricate best of breed and
                                        apcations through </p>
										
                                    <button  class="btn btn-light">Read More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="b2" class="col-lg-4 col-md-6 col-12 py-2" style="background:#391965;">
                        <div class="story-item lab-item">
                            <div class="lab-inner">
                                <div class="lab-thumb">
                                    <img id="img2" src="images/story02.jpg" alt="img">
                                </div>
                                <div class="lab-content text-white">
                                    <h4 id="he2"><a href="#">Couple Of Month</a></h4>
                                    <p>Seamlesly evolve unique web-readiness with
                                        Collabors atively fabricate best of breed and
                                        apcations through </p>
                                    
									<button  class="btn btn-light">Read More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="b3" class="col-lg-4 col-md-6 col-12 py-2" style="background:#391965;">
                        <div class="story-item lab-item">
                            <div class="lab-inner">
                                <div class="lab-thumb">
                                    <img id="img3" src="images/story03.jpg" alt="img">
                                </div>
                                <div class="lab-content text-white">
                                    <h4 id="he3"><a href="#">Media For Blog Article</a></h4>
                                    <p>Seamlesly evolve unique web-readiness with
                                        Collabors atively fabricate best of breed and
                                        apcations through </p>
                                    <button  class="btn btn-light">Read More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
		
		
		<!-------Card End------------------------>
		<footer class="bg-dark py-5">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<p class="m-0 text-center text-white">Copyright © Rishabh 2026</</p>
					</div>
						<div class="col-md-3">
							
						</div>
				</div>
			</div>
		</footer>
		
		<script src="js/jquery.3.7.min.js"></script>
		<script src="js/bootstrap.bundle.min.js"></script>
		<script src="js/main.js"></script>
		<script>
		// Example starter JavaScript for disabling form submissions if there are invalid fields
		(function() {
		  'use strict';
		  window.addEventListener('load', function() {
			// Fetch all the forms we want to apply custom Bootstrap validation styles to
			var forms = document.getElementsByClassName('needs-validation');
			// Loop over them and prevent submission
			var validation = Array.prototype.filter.call(forms, function(form) {
			  form.addEventListener('submit', function(event) {
				if (form.checkValidity() === false) {
				  event.preventDefault();
				  event.stopPropagation();
				}
				form.classList.add('was-validated');
			  }, false);
			});
		  }, false);
		})();
		</script>
	</body>
</html>