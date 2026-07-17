<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en-IN">

<head>
  <title>Aerospace Startups & eVTOL Marketing | PerformDigi Monetize</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSS -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="sass/main.css">
  <link rel="icon" type="image/x-icon" href="uploads/performdigifavicon44.png">

  <style>
  
  
  
  
  
  
  
  
  

    /* ===== Loader ===== */
    #loader {
      position: fixed;
      width: 100%;
      height: 100%;
      background: #ffffff;
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .spinner-border {
      width: 3rem;
      height: 3rem;
      color: #F58220;
    }

    /* ===== Section ===== */
    .startup-section {
      background: linear-gradient(135deg, #0B2C5F, #123A73);
      color: #ffffff;
      padding: 110px 0;
      overflow: hidden;
      position: relative;
    }

    .startup-section h2 {
      font-weight: 700;
      font-size: 42px;
      margin-bottom: 20px;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeUp 1s ease forwards;
    }

    .startup-section p {
      font-size: 18px;
      color: #e6ecf5;
      max-width: 850px;
      margin: 0 auto 50px auto;
      line-height: 1.7;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeUp 1s ease forwards;
      animation-delay: 0.3s;
    }

    /* ===== Cards ===== */
    .feature-col {
      padding: 15px;
    }

    .feature-box {
      background: #ffffff;
      color: #0B2C5F;
      padding: 35px 25px;
      border-radius: 16px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.08);
      transition: all 0.4s ease;
      height: 100%;
      text-align: center;
      opacity: 0;
      transform: translateY(40px);
      animation: fadeUp 0.8s ease forwards;
    }

    .feature-box:hover {
      transform: translateY(-10px);
      box-shadow: 0 25px 55px rgba(0,0,0,0.15);
    }

    .feature-box h5 {
      font-weight: 600;
      margin-bottom: 15px;
      font-size: 19px;
    }

    .feature-box p {
      font-size: 15px;
      color: #555;
    }

    /* Stagger animation */
    .feature-col:nth-child(1) .feature-box { animation-delay: 0.5s; }
    .feature-col:nth-child(2) .feature-box { animation-delay: 0.7s; }
    .feature-col:nth-child(3) .feature-box { animation-delay: 0.9s; }
    .feature-col:nth-child(4) .feature-box { animation-delay: 1.1s; }

    /* ===== Button ===== */
    .btn-custom {
      background: linear-gradient(135deg, #FF7A00, #F58220);
      border: none;
      padding: 14px 45px;
      font-weight: 600;
      border-radius: 50px;
      color: #fff;
      box-shadow: 0 10px 25px rgba(255,122,0,0.35);
      transition: all 0.3s ease;
    }

    .btn-custom:hover {
      transform: translateY(-4px);
      box-shadow: 0 18px 40px rgba(255,122,0,0.6);
      background: linear-gradient(135deg, #ff8c00, #ff6a00);
    }

    /* ===== Animation Keyframes ===== */
    @keyframes fadeUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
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

<div id="loader">
  <div class="spinner-border" role="status"></div>
</div>

<?php include 'top-header.php'; ?>
<?php include 'header.php'; ?>

<section class="startup-section text-center">

  <div class="container">

    <h2>🚀 Aerospace Startups & eVTOL</h2>

    <p>
      Build investor awareness and attract early adopters in emerging aerospace technologies.
      We help innovative aerospace startups position themselves as industry disruptors and secure strategic growth opportunities.
    </p>

    <div class="row">

      <div class="col-md-6 feature-col">
        <div class="feature-box">
          <h5>💼 Target Venture Capital Firms</h5>
          <p>Reach aerospace-focused VC firms and strategic investors seeking next-generation aviation technologies.</p>
        </div>
      </div>

      <div class="col-md-6 feature-col">
        <div class="feature-box">
          <h5>🧠 Thought Leadership Content</h5>
          <p>Establish authority with visionary content that positions your startup at the forefront of innovation.</p>
        </div>
      </div>

      <div class="col-md-6 feature-col">
        <div class="feature-box">
          <h5>📈 Industry Trend Visibility</h5>
          <p>Increase visibility across emerging aerospace discussions, media coverage, and trend-driven searches.</p>
        </div>
      </div>

      <div class="col-md-6 feature-col">
        <div class="feature-box">
          <h5>🤝 Network with Innovation Teams</h5>
          <p>Build connections with R&D leaders, aviation tech partners, and collaborative innovation ecosystems.</p>
        </div>
      </div>

    </div>

    <div class="mt-5">
      <a href="contact-us.php" class="btn btn-custom">
        Connect With Expert
      </a>
    </div>

  </div>

</section>

<?php include 'footer.php'; ?>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>

<script>
  $(window).on("load", function() {
    $("#loader").fadeOut(500);
  });
</script>

</body>
</html>
