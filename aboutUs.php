<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - Performdigi Monetize</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .team-member img {
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
    }
    html {
      scroll-behavior: smooth;
    }
    .nav-pills .nav-link.active {
      background-color: #0d6efd;
    }
    section {
      padding: 60px 0;
    }
    .section-heading {
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 20px;
      border-bottom: 2px solid #0d6efd;
      display: inline-block;
      padding-bottom: 5px;
    }
    ul {
      list-style-type: disc;
      padding-left: 1.5rem;
    }

     /* Banner Section */
     .about-banner {
      background: url('https://yourdomain.com/path-to-your-banner.jpg') no-repeat center center;
      background-size: cover;
      padding: 120px 0;
      color: white;
      text-align: center;
      position: relative;
    }

    .about-banner::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 0;
    }

    .about-banner h1 {
      position: relative;
      z-index: 1;
      font-size: 3rem;
      font-weight: bold;
    }

    .about-section {
      background-color: #f9f9f9;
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

<!-- Top Header -->
<?php include 'top-header.php'; ?>

<!-- Page Header & Banner -->
<section class="banner-sec seo-header common-banner-sec">
  <?php include 'header.php'; ?>


  <!-- Banner -->
<section class="about-banner">
  <div class="container">
    <h1>About Us</h1>
  </div>
</section>

  <div class="container mt-5">
    <h1 class="text-center mb-5 section-heading">About Us</h1>
    <div class="row">
      <!-- Sidebar Navigation -->
      <div class="col-md-3 mb-4">
        <ul class="nav flex-column nav-pills" id="aboutNav">
          <li class="nav-item">
            <a class="nav-link active" href="#who">Who We Are</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#why">Why Performdigi?</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#mission">Our Mission & Vision</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#success">Client Success Stories</a>
          </li>
        </ul>
      </div>

      <!-- Main Content -->
      <div class="col-md-9">

        <!-- Section: Who We Are -->
        <section id="who">
          <h2 class="section-heading">Who We Are</h2>
          <p>Performdigi Monetize Private Limited is a dynamic digital marketing agency committed to helping businesses succeed online. With a team of creative strategists, developers, designers, and marketing experts, we deliver tailored digital solutions that drive growth and maximize ROI.</p>
          <p>From startups and Shark Tank brands to manufacturers, retailers, and service professionals — we work with all types of businesses across industries to build strong digital foundations and high-performing campaigns.</p>
          <p>We are not just service providers — we are your growth partners.</p>
        </section>

        <!-- Section: Why Performdigi? -->
        <section id="why">
          <h2 class="section-heading">Why Performdigi?</h2>
          <ul>
            <li><strong>✅ Industry-Specific Expertise:</strong> We understand the unique challenges of different industries — from fashion and health to manufacturing and retail — and craft customized digital strategies that work.</li>
            <li><strong>✅ One-Stop Digital Solution:</strong> Whether you need a website, SEO, ads, social media growth, or creative assets — we provide everything under one roof.</li>
            <li><strong>✅ Result-Driven Approach:</strong> We focus on real results — more traffic, more leads, more conversions. No fluff, just performance.</li>
            <li><strong>✅ Creative + Technical Excellence:</strong> With expert developers, designers, and marketers on board, we combine creativity with data-driven strategies to build your brand's digital identity.</li>
            <li><strong>✅ Trusted by Growing Brands:</strong> Our clients include emerging startups, Shark Tank-featured companies, doctors, restaurateurs, retailers, and B2B businesses — all trusting Performdigi to scale online.</li>
            <li><strong>✅ Affordable, Transparent & Reliable:</strong> We offer flexible packages, transparent communication, and dedicated support — so you can focus on running your business while we take care of the digital side.</li>
          </ul>
        </section>

        <!-- Section: Mission & Vision -->
        <section id="mission">
          <h2 class="section-heading">Our Mission & Vision</h2>
          <p><strong>Performdigi Monetize Private Limited</strong></p>
          <p><strong>Complete Digital Marketing for Every Business</strong></p>
          <p>At Performdigi Monetize Pvt. Ltd., we specialize in helping small businesses, Shark Tank brands, manufacturers, wholesalers, retailers, service providers, and professionals grow and thrive online. Whether you're a doctor, chartered accountant, restaurant owner, cafe operator, furniture brand, jeweller, fashion label, or health-based business — we have the digital tools and strategies to elevate your presence and generate real results.</p>
          
          <h5 class="mt-4">Our Core Services Include:</h5>
          <ul>
            <li><strong>✅ Digital Marketing Solutions</strong>
              <ul>
                <li>Social Media Optimization (SMO)</li>
                <li>Organic Social Media Growth</li>
                <li>Search Engine Optimization (SEO) – Website SEO, Local SEO, YouTube SEO</li>
                <li>Pay-Per-Click Advertising (PPC)</li>
                <li>Meta Ads, Facebook Ads, Google Ads, YouTube Ads</li>
                <li>Lead Generation Campaigns</li>
              </ul>
            </li>
            <li><strong>✅ Website & App Development</strong>
              <ul>
                <li>Ecommerce Website Design & Development</li>
                <li>Shopify Website Development</li>
                <li>WordPress Website Design</li>
                <li>Custom Website Development</li>
                <li>Mobile App Development</li>
                <li>UI Designing</li>
                <li>UX</li>
              </ul>
            </li>
            <li><strong>✅ Creative Services</strong>
              <ul>
                <li>Product Photography & Shoot</li>
                <li>Graphic Designing</li>
                <li>Video Editing</li>
              </ul>
            </li>
          </ul>
        </section>

        <!-- Section: Client Success Stories -->
        <section id="success">
          <h2 class="section-heading">Client Success Stories</h2>
          <p>From increasing sales for Shark Tank-featured brands to boosting online visibility for small cafes and doctors — our clients' success speaks for itself.</p>
          <p>Stay tuned for real-life stories, testimonials, and growth case studies coming soon!</p>
        </section>

      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4 mt-5">
  <p>&copy; <?php echo date("Y"); ?> Performdigi Monetize. All rights reserved.</p>
</footer>

</body>
</html>
