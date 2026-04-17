<!doctype html>
	<html lang="en">
		<head>
			<!-- Required meta tags -->
			<meta charset="utf-8">
			<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

			<!-- Bootstrap CSS -->
			<link rel="stylesheet" href="css/bootstrap.min.css">
			<link rel="stylesheet" href="css/main.css">

			<title>TURU LAV</title>
		</head>
		<body>
			<header>
				<nav class="navbar navbar-expand-lg navbar-dark" id="mynav">
					<div class="container">
					<a href="index.html" class="navbar-brand logo">
						<img src="images/logo.png" alt="Turulav Logo">
					</a>
						<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
							<span class="navbar-toggler-icon"></span>
						</button>
						<div class="form-inline" style="position:relative;">
							<input class="form-control mr-sm-2" type="search" id="searchterm" placeholder="Search" aria-label="Search">
							<ul id="searchhints">
								<li><a href="#">gfd</a></li>
								<li><a href="#">gfd</a></li>
								<li><a href="#">gfd</a></li>
								<li><a href="#">gfd</a></li>
							</ul>
						</div>
						

						<div class="collapse navbar-collapse" id="navbarSupportedContent">
							<ul class="navbar-nav ml-auto">
								<li class="nav-item active">
									<a class="nav-link" href="home.php">Hi, <?php echo $row['name'] ?> <span class="sr-only">(current)</span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="#">Edit Profile</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="logout.php" class="btn btn-danger" style="background:red;color:yellow;">Logout</a>
								</li>
							</ul>
								
						</div>
					</div>
				</nav>
			</header>