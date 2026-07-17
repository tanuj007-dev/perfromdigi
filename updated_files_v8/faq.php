<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FAQ Section - Redesigned</title>
  <style>
    body {
        
         
     * 
  
  a{
      
  }
  
  p{
      
  }
  
  h1,h2,h3,h4 {
      
  }
  
  
  
  
  
  
  
    h2 {
      font-size: 35px !important;
    }

 

        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
      margin: 0;
      
      background-color: #ffffff;
      color: #053c7d;
    }

    .faq-section {
      background-color: #f1f8ff;
      padding: 60px 20px;
    }

    .faq-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 15px;
    }

    .faq-title {
      text-align: center;
      
      margin-bottom: 20px;
      font-weight: 700;
    }

    .faq-accordion {
      margin-top: 30px;
    }

    .faq-item {
      border-bottom: 1px solid #ccc;
      background-color: #fff;
      margin-bottom: 10px;
    }

    .faq-header {
      cursor: pointer;
      padding: 10px;
      font-weight:600;
   
     
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: background 0.3s;
    }

    .faq-header:hover {
      background-color: #eaf4ff;
    }

    .faq-header::after {
      content: "➤";
    
      transition: transform 0.3s ease;
    }

    .faq-header.active::after {
      transform: rotate(90deg);
    }

    .faq-body {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.4s ease;
    }

    .faq-content {
      padding: 0 20px 20px;
      
      line-height: 1.6;
    }

    .faq-cta {
      text-align: center;
      margin-top: 50px;
    }

    .faq-cta p {
   
      margin-bottom: 15px;
    }

    .faq-cta a {
      display: inline-block;
      padding: 10px 20px;
      background-color: #005fff;
      color: white;
      text-decoration: none;
      border-radius: 4px;
    }

    .faq-cta a:hover {
      background-color: #004acc;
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

<section class="faq-section">
  <div class="faq-container">
    <h3 class="faq-title text-dark">Frequently Asked Questions about Website Design Services</h3>

    <div class="faq-accordion">
      <div class="faq-item">
        <div class="faq-header">What is your experience in website designing?</div>
        <div class="faq-body">
          <div class="faq-content">
            We have over 5 years of experience in website designing. Our team has successfully designed and developed a diverse range of websites for various industries and businesses, from startups to established enterprises.
          </div>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-header">Can you provide examples of websites you've designed in the past?</div>
        <div class="faq-body">
          <div class="faq-content">
            Certainly. We'd be happy to share our portfolio showcasing some of our recent website design projects.
          </div>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-header">Do you offer custom website design or use templates?</div>
        <div class="faq-body">
          <div class="faq-content">
            We specialize in custom website design tailored to each client's unique needs and brand identity. While templates might serve as a starting point, our designs are personalized to reflect your business's distinct character.
          </div>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-header">How do you ensure that the website design aligns with my brand's identity?</div>
        <div class="faq-body">
          <div class="faq-content">
            We start by thoroughly understanding your brand, values, and target audience. Our design process includes consultations with you to gather your preferences and feedback. This ensures that the final design harmoniously represents your brand.
          </div>
        </div>
      </div>
    </div>

      <div class="text-center hv-question mt-md-5 mt-3 pt-0 pt-md-5">
                <p class="h4 aos-init aos-animate" data-aos="fade-up">Questions about our website design services?</p>
                <div class="smc-btn aos-init aos-animate" data-aos="fade-up" data-aos-delay="400">
                  <a href="javascript:void(0)" data-toggle="modal" data-target="#tteModal" class="common-btn blue-btn d-inline-block mt-3">Connect with Expert
                    <img src="images/explore-more.svg" alt="">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- <div class="svglines orange-line">
          <svg xmlns="http://www.w3.org/2000/svg" width="830.317" height="634.22" viewBox="0 0 830.317 634.22">
            <path id="Path_34310" data-name="Path 34310" d="M0,0C52.91,20.556,138.137,51.873,185.884,96.287,259.015,164.312,422.8,244.354,533.069,235.8s125.43-44.13,177.967-47.268c55.731-3.327,86.33,2.012,97.286-1.88" transform="translate(822.094 209.721) rotate(149)" fill="none" stroke="#f90" stroke-linecap="round" stroke-width="9.261"></path>
          </svg>

        </div>
        <div class="svglines blue-line">
          <svg xmlns="http://www.w3.org/2000/svg" width="915.635" height="666.869" viewBox="0 0 915.635 666.869">
            <path id="Path_34311" data-name="Path 34311" d="M0,0C44.484,36.171,186.095,41.743,250.233,32.011,532.333-10.8,592.912,295.216,927.662,172.747" transform="translate(906.648 180.397) rotate(149)" fill="none" stroke="#005fff" stroke-linecap="round" stroke-width="9.312"></path>
          </svg>
        </div> -->
  </div>
</section>

<script>
  document.querySelectorAll('.faq-header').forEach(header => {
    header.addEventListener('click', () => {
      const isActive = header.classList.contains('active');
      document.querySelectorAll('.faq-header').forEach(h => {
        h.classList.remove('active');
        h.nextElementSibling.style.maxHeight = null;
      });
      if (!isActive) {
        header.classList.add('active');
        const body = header.nextElementSibling;
        body.style.maxHeight = body.scrollHeight + 'px';
      }
    });
  });
</script>

</body>
</html>
