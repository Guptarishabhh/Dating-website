<!-------Card End------------------------>
			<footer class="bg-dark py-5">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<p class="m-0 text-center text-white">Copyright © Rishabh 2026</p>
						</div>
					</div>
				</div>
			</footer>
			
			<!-- The Modal -->
			<div class="modal" id="cpmodel">
				<div class="modal-dialog">
					<div class="modal-content">

						<!-- Modal Header -->
						<div class="modal-header">
							<h4 class="modal-title">Change ProPic</h4>
							<button type="button" class="close" data-dismiss="modal">&times;</button>
						</div>

						<!-- Modal body -->
						<div class="modal-body">
							<form method="POST" enctype="multipart/form-data">
								<div class="custom-file">
									<input type="file" class="custom-file-input" id="pic" name="pic">
									<label class="custom-file-label" for="customFile">Choose file</label>
								</div>
								<br><br>
								<input type="submit" class="btn btn-primary" name="uplbtn" value="Upload Now">
							</form>
						</div>

						<!-- Modal footer
						<div class="modal-footer">
							<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
						</div>						
						 -->
					</div>
				</div>
			</div>
			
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
			
			$(".custom-file-input").on("change", function() {
			  var fileName = $(this).val().split("\\").pop();
			  $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
			});
			</script>
			<script>
			$(document).ready(function() {
				$('#searchterm').keyup(function(e) {
					//alert("sdsdsd");
					var st=$("#searchterm").val();
					st=st.trim();
					if(st!=""){
						var datastring="searchtermwa="+st+"&unm=rambabau";
						//alert(datastring);
						$.ajax({
							type: "POST", // Use the POST method
							url: "ajaxprocess.php", // The PHP file to call
							data: datastring, // The data to send
							beforeSend: function() {
								//alert("req is ready go");
							},
							success: function(respo) {
								//alert("success ho gaya");
								$("#searchhints").html(respo);
								$("#searchhints").fadeIn(1000);
							},
							error: function(jqXHR, textStatus, errorThrown) {
								alert("Errror aa gayi")
							},
							complete: function() {
								//alert("ajax req pooori complete ho gayi");
							}
						});
					}else{
						$("#searchhints").fadeOut(1000);
					}
				});
				
				$('#searchterm').blur(function() {
					$("#searchhints").fadeOut(1000);
				});
				
				$('#postbtn').click(function() {
					var pc=$("#postcontent").val();
					pc=pc.trim();
					if(pc!=""){
						var datastring="postcontent="+pc+"&unm=rambabau";
						//alert(datastring);
						$.ajax({
							type: "POST", // Use the POST method
							url: "ajaxprocess.php", // The PHP file to call
							data: datastring, // The data to send
							beforeSend: function() {
								//alert("req is ready go");
								$('#postbtn').prop('disabled', true);
							},
							success: function(respo) {
								//alert(respo);
								$("#allposts").prepend(respo);
							},
							error: function(jqXHR, textStatus, errorThrown) {
								alert("Errror aa gayi")
							},
							complete: function() {
								//alert("ajax req pooori complete ho gayi");
								$('#postbtn').prop('disabled', false);
								$("#postcontent").val("");
							}
						});
					}else{
						alert("Plz write Something");
						$("#postcontent").focus();
					}
				});
				
				$('#jjj').click(function() {
					
						$.ajax({
							type: "POST", // Use the POST method
							url: "ajaxprocess1.php", // The PHP file to call
							data: "", // The data to send
							beforeSend: function() {
								alert("req is ready go");
							},
							success: function(respo) {
								alert("success ho gaya");
								alert(respo);
							},
							error: function(jqXHR, textStatus, errorThrown) {
								alert("Errror aa gayi")
							},
							complete: function() {
								alert("ajax req pooori complete ho gayi");
							}
						});
				});
				
			});
			</script>
		</body>
	</html>