$(document).ready(function(){
	// Listen to register button
	$('#register').on('click', function(){
	  register();
	});
  
	// Listen to reset password button
	$('#resetPasswordButton').on('click', function(){
	  resetPassword();
	});
  
	// Listen to login button
	$('#login').on('click', function(){
	  login();
	});
  });
  
  // Helper: show error
  function showError(selector, msg) {
	$(selector).html(
	  '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button>' +
	  msg + '</div>'
	);
  }
  
  // Function to register a new user
  function register(){
	var fullName = $('#registerFullName').val().trim();
	var username = $('#registerUsername').val().trim();
	var pass1    = $('#registerPassword1').val();
	var pass2    = $('#registerPassword2').val();
  
	// Client-side validation
	if(!fullName) {
	  showError('#registerMessage', 'Please enter your full name.');
	  return;
	}
	if(!username) {
	  showError('#registerMessage', 'Please enter your username (email).');
	  return;
	}
	// simple email regex
	var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	if(!emailRe.test(username)) {
	  showError('#registerMessage', 'Please enter a valid email address.');
	  return;
	}
	if(!pass1 || !pass2) {
	  showError('#registerMessage', 'Please enter and confirm your password.');
	  return;
	}
	if(pass1 !== pass2) {
	  showError('#registerMessage', 'Passwords do not match.');
	  return;
	}
	if(pass1.length < 6) {
	  showError('#registerMessage', 'Password must be at least 6 characters.');
	  return;
	}
  
	// If all good, send AJAX
	$.ajax({
	  url: 'model/login/register.php',
	  method: 'POST',
	  data: {
		registerFullName: fullName,
		registerUsername: username,
		registerPassword1: pass1,
		registerPassword2: pass2
	  },
	  success: function(data){
		$('#registerMessage').html(data);
	  }
	});
  }
  
  // Function to reset password
  function resetPassword(){
	var username = $('#resetPasswordUsername').val().trim();
	var pass1    = $('#resetPasswordPassword1').val();
	var pass2    = $('#resetPasswordPassword2').val();
  
	// Validation
	if(!username) {
	  showError('#resetPasswordMessage', 'Please enter your username.');
	  return;
	}
	if(!pass1 || !pass2) {
	  showError('#resetPasswordMessage', 'Please enter and confirm your new password.');
	  return;
	}
	if(pass1 !== pass2) {
	  showError('#resetPasswordMessage', 'New passwords do not match.');
	  return;
	}
	if(pass1.length < 6) {
	  showError('#resetPasswordMessage', 'Password must be at least 6 characters.');
	  return;
	}
  
	// AJAX call
	$.ajax({
	  url: 'model/login/resetPassword.php',
	  method: 'POST',
	  data: {
		resetPasswordUsername: username,
		resetPasswordPassword1: pass1,
		resetPasswordPassword2: pass2
	  },
	  success: function(data){
		$('#resetPasswordMessage').html(data);
	  }
	});
  }
  
  // Function to login a user
  function login(){
	var username = $('#loginUsername').val().trim();
	var password = $('#loginPassword').val();
  
	// Validation
	if(!username) {
	  showError('#loginMessage', 'Please enter your username.');
	  return;
	}
	if(!password) {
	  showError('#loginMessage', 'Please enter your password.');
	  return;
	}
  
	// AJAX call
	$.ajax({
	  url: 'model/login/checkLogin.php',
	  method: 'POST',
	  data: {
		loginUsername: username,
		loginPassword: password
	  },
	  success: function(data){
		$('#loginMessage').html(data);
		if(data.indexOf('Redirecting') >= 0){
		  window.location = 'index.php';
		}
	  }
	});
  }
  