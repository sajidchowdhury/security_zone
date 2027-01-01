<?php
// Company name for the login branding (presentation only; falls back if the
// database cannot be reached - the login form itself must always render).
require_once('connect_me.php');
$sz_company = 'SecurityZone';
try {
    $q = DB::conn()->query("SELECT COALESCE(NULLIF(`short_name`,''), `name`) FROM `setup_company` WHERE `status` = 'Active' LIMIT 1");
    if ($q) { $r = $q->fetchColumn(); if ($r) { $sz_company = $r; } }
} catch (Throwable $e) { /* keep the fallback name */ }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<base href="/">


	<title><?php print htmlspecialchars($sz_company); ?> - Login</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->
	<link rel="icon" type="image/svg+xml" href="img/favicon.svg"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login_resourse/vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login_resourse/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login_resourse/vendor/animate/animate.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login_resourse/vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login_resourse/vendor/select2/select2.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="login_resourse/css/util.css">
	<link rel="stylesheet" type="text/css" href="login_resourse/css/main.css">
<!--===============================================================================================-->
	<style>
		/* SecurityZone login theme - overrides the template's vendor colours only */
		.container-login100 { background: linear-gradient(135deg, #0c192b 0%, #142238 45%, #1e3a5f 100%); }
		.wrap-login100 { border-radius: 14px; box-shadow: 0 24px 60px rgba(0, 0, 0, .35); }
		.login100-form-title,
		.sz-brand-name {
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
			color: #172033;
			font-weight: 700;
		}
		.login100-form-btn {
			background: #2563eb;
			border-radius: 8px;
			font-weight: 600;
			letter-spacing: 1px;
			transition: background-color .15s ease;
		}
		.login100-form-btn:hover { background: #1d4ed8; }
		.sz-brand-pic { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 16px; }
		.sz-brand-pic img { width: 96px; height: 96px; border-radius: 22px; box-shadow: 0 14px 32px rgba(37, 99, 235, .35); }
		.sz-brand-name { font-size: 25px; line-height: 1.2; text-align: center; }
		.sz-brand-tag { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; font-size: 13px; font-weight: 500; color: #64748b; text-align: center; letter-spacing: .4px; }
		.sz-footer-note { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; font-size: 12px; font-weight: 500; color: #94a3b8; }
	</style>
<!--===============================================================================================-->
</head>
<body>

	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<div class="login100-pic js-tilt" data-tilt>
					<div class="sz-brand-pic">
						<img src="img/favicon.svg" alt="">
						<div class="sz-brand-name"><?php print htmlspecialchars($sz_company); ?></div>
						<div class="sz-brand-tag">Inventory &amp; Business Management</div>
					</div>
				</div>
				<form action="/login.inc.php" class="login100-form validate-form" method="post">

				
					<span class="login100-form-title">
						Member Login
					</span>

					<div class="wrap-input100 validate-input" >
						<input class="input100" type="text" name="user_name" placeholder="User Name">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-envelope" aria-hidden="true"></i>
						</span>
					</div>

					<div class="wrap-input100 validate-input" data-validate = "Password is required">
						<input class="input100" type="password" name="pwd" placeholder="Password">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-lock" aria-hidden="true"></i>
						</span>
					</div>
					
					<div class="container-login100-form-btn">
				
                        <input type="submit" name="submit" class="login100-form-btn" value="Login">


					</div>

					<div class="text-center p-t-12">
					
						<a class="txt2" href="#">
						<?php
	if(isset($_GET['error'])){
		if($_GET['error'] == 'emptyinput'){
		  print '<b style="color:red">Need to fill all field</b>';
		}else if($_GET['error'] == 'stmfailed'){
			print '<b style="color:red">Somthing wrong</b>';

		}else if($_GET['error'] == 'wronglogin'){
			print '<b style="color:red">User Name not found</b>';

		}else if($_GET['error'] == 'wronglogin'){
			
			print '<b style="color:red">User Name not found</b>';
		}else if($_GET['error'] == 'logout'){
			print '<b style="color:red">You are Logout</b>';
		}else if($_GET['error'] == 'wronglink'){
			print '<b style="color:red">Please Login </b>';
		}else if($_GET['error'] == 'New'){
			print '<b style="color:green">Lets make a fresh start</b>';

		}else{                            

			print '<b style="color:red">####</b>';
		}

	}
	?>
						</a>
					</div>
                    <div class="text-center p-t-12">
						<span class="txt1">
						
						</span>
						<a class="txt2" href="#">
							
						</a>
					</div>
					<div class="text-center p-t-136">
						<span class="sz-footer-note"><?php print htmlspecialchars($sz_company); ?> &middot; <?php print date('Y'); ?></span>
					</div>
				</form>
			</div>
		</div>
	</div>
	
	

	
<!--===============================================================================================-->	
	<script src="login_resourse/vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="login_resourse/vendor/bootstrap/js/popper.js"></script>
	<script src="login_resourse/vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="login_resourse/vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="login_resourse/vendor/tilt/tilt.jquery.min.js"></script>
	<script >
		$('.js-tilt').tilt({
			scale: 1.1
		})
	</script>
<!--===============================================================================================-->

</body>
</html>