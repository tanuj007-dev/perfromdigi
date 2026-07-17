<?php require_once __DIR__ . '/config.php'; ?>
<?php require_once __DIR__ . '/includes/captcha.php'; ?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-IN" lang="en-IN">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
  <title>Payment - Complete Your Transaction</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="sass/main.css">
  <link rel='stylesheet' href='assets/css/owl.carousel.css'>
  <link rel='stylesheet' href='assets/css/owl.theme.default.css'>
  <link rel="stylesheet" href="assets/css/aos.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="fonts/font-awesome.min.css" />
  <link rel="icon" type="image/x-icon" href="images/fav.jpeg">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
      body, p, h1, h2, h3, h4, h5, h6, a, span, div, li, ul, input, button, select, textarea, label {
          font-family: 'Inter', sans-serif !important;
      }
      
      .payment-container {
          max-width: 800px;
          margin: 60px auto;
          background: #ffffff;
          border-radius: 16px;
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
          padding: 50px;
      }
      .payment-header {
          text-align: center;
          margin-bottom: 40px;
      }
      .payment-header h1 {
          font-size: 2.2rem;
          color: #053c7d;
          font-weight: 700;
          margin-bottom: 10px;
      }
      .section-title {
          text-align: center;
          font-size: 1.5rem;
          color: #333;
          font-weight: 600;
          margin-bottom: 25px;
          position: relative;
      }
      .section-title::after {
          content: '';
          width: 50px;
          height: 3px;
          background: #ff8500;
          display: block;
          margin: 10px auto 0;
          border-radius: 2px;
      }
      .bank-details-card {
          background: #fdfdfd;
          border: 1px solid #eee;
          border-radius: 12px;
          padding: 30px;
          margin-bottom: 40px;
          box-shadow: 0 4px 15px rgba(0,0,0,0.02);
      }
      .detail-row {
          display: flex;
          justify-content: space-between;
          padding: 12px 0;
          border-bottom: 1px dashed #e0e0e0;
      }
      .detail-row:last-child {
          border-bottom: none;
      }
      .detail-label {
          font-weight: 600;
          color: #555;
          width: 40%;
      }
      .detail-value {
          font-weight: 500;
          color: #222;
          width: 60%;
          text-align: right;
      }
      .qr-section {
          background: #f4f7ff;
          border-radius: 16px;
          padding: 40px;
          text-align: center;
          max-width: 400px;
          margin: 0 auto;
          box-shadow: 0 8px 25px rgba(5, 60, 125, 0.08);
      }
      .qr-header {
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 10px;
          margin-bottom: 20px;
      }
      .qr-header img {
          width: 32px;
          height: 32px;
          border-radius: 50%;
      }
      .qr-header span {
          font-size: 1.2rem;
          font-weight: 600;
          color: #333;
      }
      .qr-code-box {
          background: white;
          padding: 20px;
          border-radius: 12px;
          display: inline-block;
          margin-bottom: 15px;
          box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      }
      .qr-code-box img {
          width: 200px;
          height: 200px;
      }
      .upi-id {
          font-size: 1rem;
          color: #555;
          margin-bottom: 15px;
          font-weight: 500;
      }
      .scan-text {
          color: #777;
          font-size: 0.9rem;
      }
      .payment-footer {
          text-align: center;
          margin-top: 50px;
          font-size: 1.2rem;
          font-weight: 600;
          color: #053c7d;
          font-style: italic;
      }
      
      @media (max-width: 768px) {
          .payment-container {
              padding: 30px 20px;
              margin: 30px auto;
          }
          .detail-row {
              flex-direction: column;
              text-align: left;
          }
          .detail-label, .detail-value {
              width: 100%;
              text-align: left;
          }
          .detail-value {
              margin-top: 5px;
          }
      }
  </style>
</head>

<body>
  <!-- ========================top header =========================== -->
  <?php include 'top-header.php'; ?>
  <!-- ========================top header =========================== -->

  <div id="smooth-wrapper">
    <div id="smooth-content">

      <section class="banner-sec seo-header common-banner-sec">
        <!-- ======================== header =========================== -->
        <?php include 'header.php'; ?>
        <!-- ======================== header =========================== -->
      </section>

      <!-- Page Content -->
      <main style="background-color: #f8f9fa; padding: 40px 0;">
          <div class="container">
              <div class="payment-container">
                  
                  <div class="payment-header">
                      <h1>Complete Your Service Transaction</h1>
                  </div>

                  <h2 class="section-title">Bank Account Details</h2>
                  <div class="bank-details-card">
                      <div class="detail-row">
                          <div class="detail-label">Account Number</div>
                          <div class="detail-value">1952102100000695</div>
                      </div>
                      <div class="detail-row">
                          <div class="detail-label">Bank Name</div>
                          <div class="detail-value">Punjab National bank</div>
                      </div>
                      <div class="detail-row">
                          <div class="detail-label">Beneficiary Name</div>
                          <div class="detail-value">KESHAV RAM ENTERPRISES</div>
                      </div>
                      <div class="detail-row">
                          <div class="detail-label">Branch</div>
                          <div class="detail-value">Pooth Kalan, New Delhi-110086</div>
                      </div>
                      <div class="detail-row">
                          <div class="detail-label">IFSC Code</div>
                          <div class="detail-value">PUNB0195210</div>
                      </div>
                  </div>

                  <h2 class="section-title">Pay via QR Code</h2>
                  <div class="qr-section" style="padding: 0; background: transparent; box-shadow: none;">
                      <img src="images/payment-qr.jpg" alt="Payment QR Code" style="max-width: 100%; border-radius: 16px; display: block; margin: 0 auto; box-shadow: 0 8px 25px rgba(5, 60, 125, 0.08);">
                  </div>

                  <div class="payment-footer">
                      Subscribe for the exclusive updates!
                  </div>

              </div>
          </div>
      </main>
      <!-- Page Content End -->

      <!-- ======================== footer =========================== -->
      <?php include 'footer.php'; ?>
      <!-- ======================== footer =========================== -->
    </div>
  </div>
  
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/owl.carousel.min.js"></script>
  <script src="assets/js/aos.js"></script>
  <script>
    if (typeof AOS !== 'undefined') AOS.init();
  </script>
</body>
</html>
