<?php
	session_start();
	
	// Check if user is already logged in
	if(isset($_SESSION['loggedIn'])){
		header('Location: index.php');
		exit();
	}
	
	require_once('inc/config/constants.php');
	require_once('inc/config/db.php');
	require_once('inc/header.html');
?>
<body>
<?php
$action = '';
if(isset($_GET['action'])){
	$action = $_GET['action'];
	if($action == 'register'){
?>
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-sm-12 col-md-5 col-lg-5">
				<div class="card">
					<div class="card-header">Register</div>
					<div class="card-body">
						<form id="registerForm" action="" method="post" novalidate>
							<div id="registerMessage"></div>
							<div class="form-group">
								<label for="registerFullName">Name<span class="requiredIcon">*</span></label>
								<input type="text" class="form-control" id="registerFullName" name="registerFullName" required maxlength="20" pattern="[A-Za-z\s]{1,20}" title="Only letters and spaces allowed, up to 20 characters.">
								<div class="invalid-feedback">Name should contain only letters and spaces (max 20 characters)</div>
							</div>
							<div class="form-group">
								<label for="registerUsername">Username<span class="requiredIcon">*</span></label>
								<input type="email" class="form-control" id="registerUsername" name="registerUsername" autocomplete="on" required>
								<div class="invalid-feedback">Please enter a valid email address</div>
							</div>
							<div class="form-group">
								<label for="registerPassword1">Password<span class="requiredIcon">*</span></label>
								<input type="password" class="form-control" id="registerPassword1" name="registerPassword1" minlength="6" required>
								<div class="invalid-feedback">Password must be at least 6 characters long</div>
							</div>
							<div class="form-group">
								<label for="registerPassword2">Re-enter password<span class="requiredIcon">*</span></label>
								<input type="password" class="form-control" id="registerPassword2" name="registerPassword2" minlength="6" required>
								<div class="invalid-feedback">Passwords do not match</div>
							</div>
							<a href="login.php" class="btn btn-primary">Login</a>
							<button type="submit" id="register" class="btn btn-success">Register</button>
							<a href="login.php?action=resetPassword" class="btn btn-warning">Reset Password</a>
							<button type="reset" class="btn">Clear</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php
		require 'inc/footer.php';
		echo '</body></html>';
		exit();
	} elseif($action == 'resetPassword'){
?>
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-sm-12 col-md-5 col-lg-5">
				<div class="card">
					<div class="card-header">Reset Password</div>
					<div class="card-body">
						<form id="resetPasswordForm" action="" method="post" novalidate>
							<div id="resetPasswordMessage"></div>
							<div class="form-group">
								<label for="resetPasswordUsername">Username</label>
								<input type="email" class="form-control" id="resetPasswordUsername" name="resetPasswordUsername" required>
								<div class="invalid-feedback">Please enter a valid email address</div>
							</div>
							<div class="form-group">
								<label for="resetPasswordPassword1">New Password</label>
								<input type="password" class="form-control" id="resetPasswordPassword1" name="resetPasswordPassword1" minlength="6" required>
								<div class="invalid-feedback">Password must be at least 6 characters long</div>
							</div>
							<div class="form-group">
								<label for="resetPasswordPassword2">Confirm New Password</label>
								<input type="password" class="form-control" id="resetPasswordPassword2" name="resetPasswordPassword2" minlength="6" required>
								<div class="invalid-feedback">Passwords do not match</div>
							</div>
							<a href="login.php" class="btn btn-primary">Login</a>
							<a href="login.php?action=register" class="btn btn-success">Register</a>
							<button type="submit" id="resetPasswordButton" class="btn btn-warning">Reset Password</button>
							<button type="reset" class="btn">Clear</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php
		require 'inc/footer.php';
		echo '</body></html>';
		exit();
	}
}
?>

<!-- Default Page Content (Login Form) -->
<div class="container">
	<div class="row justify-content-center">
		<div class="col-sm-12 col-md-5 col-lg-5">
			<div class="card">
				<div class="card-header">Login</div>
				<div class="card-body">
					<form id="loginForm" action="" method="post" novalidate>
						<div id="loginMessage"></div>
						<div class="form-group">
							<label for="loginUsername">Username</label>
							<input type="email" class="form-control" id="loginUsername" name="loginUsername" required>
							<div class="invalid-feedback">Please enter a valid email address</div>
						</div>
						<div class="form-group">
							<label for="loginPassword">Password</label>
							<input type="password" class="form-control" id="loginPassword" name="loginPassword" minlength="6" required>
							<div class="invalid-feedback">Password must be at least 6 characters long</div>
						</div>
						<button type="submit" id="login" class="btn btn-primary">Login</button>
						<a href="login.php?action=register" class="btn btn-success">Register</a>
						<a href="login.php?action=resetPassword" class="btn btn-warning">Reset Password</a>
						<button type="reset" class="btn">Clear</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Form Validation Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Login form validation
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', function(event) {
      event.preventDefault(); // Prevent default form submission
      
      const loginUsername = document.getElementById('loginUsername');
      const loginPassword = document.getElementById('loginPassword');
      const loginMessage = document.getElementById('loginMessage');
      let isValid = true;
      
      // Reset previous error messages
      loginMessage.innerHTML = '';
      loginMessage.className = '';
      resetValidationStyles(loginForm);
      
      // Validate email format
      if (!validateEmail(loginUsername.value)) {
        markInvalid(loginUsername);
        isValid = false;
      } else {
        markValid(loginUsername);
      }
      
      // Validate password length
      if (loginPassword.value.length < 6) {
        markInvalid(loginPassword);
        isValid = false;
      } else {
        markValid(loginPassword);
      }
      
      // If validation passes, submit the form
      if (isValid) {
        loginMessage.innerHTML = 'Validation successful! Processing login...';
        loginMessage.className = 'alert alert-success';
        setTimeout(function() {
          loginForm.submit();
        }, 500);
      } else {
        loginMessage.innerHTML = 'Please correct the errors below.';
        loginMessage.className = 'alert alert-danger';
      }
    });
  }
  
  // Register form validation
  const registerForm = document.getElementById('registerForm');
  if (registerForm) {
    registerForm.addEventListener('submit', function(event) {
      event.preventDefault(); // Prevent default form submission
      
      const registerFullName = document.getElementById('registerFullName');
      const registerUsername = document.getElementById('registerUsername');
      const registerPassword1 = document.getElementById('registerPassword1');
      const registerPassword2 = document.getElementById('registerPassword2');
      const registerMessage = document.getElementById('registerMessage');
      let isValid = true;
      
      // Reset previous error messages
      registerMessage.innerHTML = '';
      registerMessage.className = '';
      resetValidationStyles(registerForm);
      
      // Validate full name (letters and spaces only)
      const namePattern = /^[A-Za-z\s]{1,20}$/;
      if (!namePattern.test(registerFullName.value)) {
        markInvalid(registerFullName);
        isValid = false;
      } else {
        markValid(registerFullName);
      }
      
      // Validate email format
      if (!validateEmail(registerUsername.value)) {
        markInvalid(registerUsername);
        isValid = false;
      } else {
        markValid(registerUsername);
      }
      
      // Validate password length
      if (registerPassword1.value.length < 6) {
        markInvalid(registerPassword1);
        isValid = false;
      } else {
        markValid(registerPassword1);
      }
      
      // Check if passwords match
      if (registerPassword2.value.length < 6 || registerPassword1.value !== registerPassword2.value) {
        markInvalid(registerPassword2);
        isValid = false;
      } else {
        markValid(registerPassword2);
      }
      
      // If validation passes, submit the form
      if (isValid) {
        registerMessage.innerHTML = 'Validation successful! Processing registration...';
        registerMessage.className = 'alert alert-success';
        setTimeout(function() {
          registerForm.submit();
        }, 500);
      } else {
        registerMessage.innerHTML = 'Please correct the errors below.';
        registerMessage.className = 'alert alert-danger';
      }
    });
  }
  
  // Reset Password form validation
  const resetPasswordForm = document.getElementById('resetPasswordForm');
  if (resetPasswordForm) {
    resetPasswordForm.addEventListener('submit', function(event) {
      event.preventDefault(); // Prevent default form submission
      
      const resetPasswordUsername = document.getElementById('resetPasswordUsername');
      const resetPasswordPassword1 = document.getElementById('resetPasswordPassword1');
      const resetPasswordPassword2 = document.getElementById('resetPasswordPassword2');
      const resetPasswordMessage = document.getElementById('resetPasswordMessage');
      let isValid = true;
      
      // Reset previous error messages
      resetPasswordMessage.innerHTML = '';
      resetPasswordMessage.className = '';
      resetValidationStyles(resetPasswordForm);
      
      // Validate email format
      if (!validateEmail(resetPasswordUsername.value)) {
        markInvalid(resetPasswordUsername);
        isValid = false;
      } else {
        markValid(resetPasswordUsername);
      }
      
      // Validate password length
      if (resetPasswordPassword1.value.length < 6) {
        markInvalid(resetPasswordPassword1);
        isValid = false;
      } else {
        markValid(resetPasswordPassword1);
      }
      
      // Check if passwords match
      if (resetPasswordPassword2.value.length < 6 || resetPasswordPassword1.value !== resetPasswordPassword2.value) {
        markInvalid(resetPasswordPassword2);
        isValid = false;
      } else {
        markValid(resetPasswordPassword2);
      }
      
      // If validation passes, submit the form
      if (isValid) {
        resetPasswordMessage.innerHTML = 'Validation successful! Processing password reset...';
        resetPasswordMessage.className = 'alert alert-success';
        setTimeout(function() {
          resetPasswordForm.submit();
        }, 500);
      } else {
        resetPasswordMessage.innerHTML = 'Please correct the errors below.';
        resetPasswordMessage.className = 'alert alert-danger';
      }
    });
  }
  
  // Utility functions
  function validateEmail(email) {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailPattern.test(email);
  }
  
  function markInvalid(element) {
    element.classList.add('is-invalid');
    element.classList.remove('is-valid');
    element.focus();
  }
  
  function markValid(element) {
    element.classList.add('is-valid');
    element.classList.remove('is-invalid');
  }
  
  function resetValidationStyles(form) {
    const inputs = form.querySelectorAll('input');
    inputs.forEach(function(input) {
      input.classList.remove('is-invalid');
      input.classList.remove('is-valid');
    });
  }
});
</script>

<?php require 'inc/footer.php'; ?>
</body>
</html>