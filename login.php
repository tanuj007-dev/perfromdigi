<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Redirect if already logged in
if (!empty($_SESSION['verified_phone']) && isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-IN" lang="en-IN">

<head>
  <title>Login / Sign Up - PerformDigi Monetize</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="sass/main.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" type="text/css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body {
        
        background: linear-gradient(135deg, #f5f8fc 0%, #fdf9f5 50%, #f5f7fc 100%);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .login-container {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }
    .login-box {
        background: #fff;
        padding: 40px 50px;
        border-radius: 20px;
        box-shadow: 0 8px 40px rgba(5,60,125,0.10);
        width: 100%;
        max-width: 500px;
        border-top: 4px solid #ff8500;
        text-align: center;
    }
    .login-title {
        color: #053c7d;
        font-weight: 800;
        font-size: 26px;
        margin-bottom: 10px;
    }
    .login-sub {
        color: #777;
        margin-bottom: 30px;
        font-size: 14px;
    }
    .form-group {
        text-align: left;
        margin-bottom: 20px;
    }
    .zmxncvo {
        font-size: 14px;
        font-weight: 600;
        color: #053c7d;
        margin-bottom: 8px;
        display: block;
    }
    .kjhdsf {
        width: 100%;
        padding: 12px 18px;
        border: 2px solid #053c7d !important;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s;
    }
    .kjhdsf:focus {
        border-color: #ff8500 !important;
        outline: none;
    }
    .btn-nav-submit {
        background: linear-gradient(90deg, #053c7d, #0e5db8);
        color: #fff;
        border: none;
        padding: 14px 20px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        width: 100%;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-nav-submit:hover {
        background: linear-gradient(90deg, #ff8500, #ffaa00);
    }
  </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body, p, h1, h2, h3, h4, h5, h6, a, span, div, li, ul, input, button, select, textarea, label {
            font-family: 'Inter', sans-serif !important;
        }
    </style>
</head>
<body>
  <?php include 'top-header.php'; ?>
  <?php include 'header.php'; ?>

  <div class="login-container">
      <div class="login-box" id="loginFormSection">
          <h2 class="login-title">Login / Sign Up</h2>
          <p class="login-sub">Enter your details to receive an OTP and access your account.</p>

          <form id="loginForm">
              <div class="form-group" style="display: flex; gap: 10px;">
                  <div style="flex: 1;">
                      <label class="zmxncvo">First Name</label>
                      <input type="text" id="log_firstName" class="kjhdsf" placeholder="e.g. John" required>
                  </div>
                  <div style="flex: 1;">
                      <label class="zmxncvo">Last Name (Optional)</label>
                      <input type="text" id="log_lastName" class="kjhdsf" placeholder="e.g. Doe">
                  </div>
              </div>
              <div class="form-group">
                  <label class="zmxncvo">Email Address</label>
                  <input type="email" id="log_email" class="kjhdsf" placeholder="john@example.com" required>
              </div>
              <div class="form-group">
                  <label class="zmxncvo">Phone Number</label>
                  <input type="tel" id="log_phone" class="kjhdsf" placeholder="Enter phone number" required>
              </div>
              <button type="submit" class="btn-nav-submit" id="btnSendOtp">Send OTP</button>
          </form>
      </div>

      <div class="login-box" id="otpSection" style="display: none;">
          <h2 class="login-title">Verify OTP</h2>
          <p class="login-sub">We sent a 6-digit code to <strong id="showEmail" style="color:#053c7d;"></strong>.</p>
          <div class="form-group text-center">
              <input type="text" id="log_otp" class="kjhdsf text-center" maxlength="6" placeholder="------" style="font-size: 24px; letter-spacing: 10px; font-weight: bold; padding: 15px;">
          </div>
          <button type="button" class="btn-nav-submit" id="btnVerifyOtp" style="margin-bottom: 15px;">Verify & Login</button>
          <a href="javascript:void(0)" onclick="resendOtp()" style="color: #ff8500; font-weight: 600; font-size: 14px;">Resend OTP</a>
      </div>
  </div>

  <?php include 'footer.php'; ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
      $('#loginForm').on('submit', function(e) {
          e.preventDefault();
          var fn = $('#log_firstName').val().trim();
          var em = $('#log_email').val().trim();
          var ph = $('#log_phone').val().trim();

          $('#btnSendOtp').prop('disabled', true).text('Sending...');

          $.ajax({
              url: '/send-otp',
              type: 'POST',
              data: { phone: ph, email: em, firstName: fn },
              dataType: 'json',
              success: function(res) {
                  $('#btnSendOtp').prop('disabled', false).text('Send OTP');
                  if (res.success) {
                      $('#showEmail').text(em);
                      $('#loginFormSection').hide();
                      $('#otpSection').fadeIn();
                  } else {
                      alert('Error: ' + res.error);
                  }
              },
              error: function() {
                  $('#btnSendOtp').prop('disabled', false).text('Send OTP');
                  alert('Server error connecting to OTP service.');
              }
          });
      });

      $('#btnVerifyOtp').on('click', function() {
          var fn = $('#log_firstName').val().trim();
          var ln = $('#log_lastName').val().trim();
          var em = $('#log_email').val().trim();
          var ph = $('#log_phone').val().trim();
          var otp = $('#log_otp').val().trim();

          if (!otp) { alert('Enter OTP.'); return; }

          $('#btnVerifyOtp').prop('disabled', true).text('Verifying...');

          $.ajax({
              url: '/verify-otp',
              type: 'POST',
              data: { phone: ph, email: em, firstName: fn, lastName: ln, otp: otp },
              dataType: 'json',
              success: function(res) {
                  $('#btnVerifyOtp').prop('disabled', false).text('Verify & Login');
                  if (res.success) {
                      window.location.href = 'profile.php';
                  } else {
                      alert('Error: ' + res.error);
                  }
              },
              error: function() {
                  $('#btnVerifyOtp').prop('disabled', false).text('Verify & Login');
                  alert('Verification request failed.');
              }
          });
      });

      function resendOtp() {
          $('#loginForm').submit();
      }
  </script>
</body>
</html>
