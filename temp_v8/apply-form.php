<?php require_once __DIR__ . '/config.php'; ?>
<?php require_once __DIR__ . '/includes/captcha.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apply Form</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <?php if (pdm_recaptcha_enabled()): ?>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <?php endif; ?>
  <style>
    body { background-color: #f4f4f4; padding: 40px 20px;  }
    .form-container {
      background-color: #fff; padding: 30px; max-width: 600px; margin: auto;
      border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 { color: #003366; }
  </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body, p, h1, h2, h3, h4, h5, h6, a, span, div, li, ul, input, button, select, textarea, label {
            font-family: 'Inter', sans-serif !important;
        }
    </style>
</head>
<body>
  <div class="form-container">
    <h2 class="mb-4"><b>Apply for </b><span id="job-title"><b>Job</b></span></h2>
    <form id="applyForm" action="./submit-form.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="position" id="position" value="">
      <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Your name" required></div>
      <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email Address" required></div>
      <div class="mb-3"><input type="tel" name="phone" class="form-control" placeholder="Phone Number" required></div>
      <div class="mb-3">
        <label class="form-label"><b>Upload Resume</b></label>
        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx,image/*" required>
      </div>
      <div class="mb-3">
        <textarea name="message" rows="5" class="form-control" placeholder="Write your message here..." required></textarea>
      </div>

      <?php if (pdm_recaptcha_enabled()): ?>
        <?php $recaptchaCallback = 'pdmEnableApplySubmit'; include __DIR__ . '/includes/recaptcha-field.php'; ?>
      <?php elseif (pdm_captcha_enabled()): ?>
        <?php $suffix = '_apply'; $captchaSubmitBtnId = 'applySubmitBtn'; include __DIR__ . '/includes/captcha-field.php'; ?>
      <?php endif; ?>

      <button type="submit" id="applySubmitBtn" class="btn btn-primary w-100" <?= (pdm_recaptcha_enabled() || pdm_captcha_enabled()) ? 'disabled' : '' ?>>Submit Application</button>
    </form>
  </div>
  <script>
    const urlParams = new URLSearchParams(window.location.search);
    const jobTitle = urlParams.get('job');
    if (jobTitle) {
      document.getElementById('job-title').textContent = jobTitle;
      document.getElementById('position').value = jobTitle;
    }
    function pdmEnableApplySubmit() {
      var btn = document.getElementById('applySubmitBtn');
      if (btn) btn.disabled = false;
    }
    document.getElementById('applyForm').addEventListener('submit', function (e) {
      <?php if (pdm_recaptcha_enabled()): ?>
      if (typeof grecaptcha === 'undefined' || !grecaptcha.getResponse()) {
        e.preventDefault();
        alert('Please verify you are not a robot.');
      }
      <?php elseif (pdm_captcha_enabled()): ?>
      if (!document.getElementById('static_human_check_apply').checked) {
        e.preventDefault();
        alert('Please confirm you are not a robot.');
      }
      <?php endif; ?>
    });
  </script>
</body>
</html>
