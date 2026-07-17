import sys
import re

file_path = 'about.php'
with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

replacement = '''</head>

<body>
  <!-- ========================top header =========================== -->
  <?php include 'top-header.php'; ?>
  <!-- ========================top header =========================== -->

  <section class="banner-sec seo-header common-banner-sec" style="padding-bottom: 0;">
        <!-- ======================== header =========================== -->
        <?php include 'header.php'; ?>
        <!-- ======================== header =========================== -->

        <div class="container-fluid" style="padding-left: 0; padding-right: 0; overflow: hidden;">
            <div class="row m-0 align-items-stretch" style="min-height: calc(100vh - 100px);">
                
                <!-- Left Content -->
                <div class="col-lg-6 d-flex flex-column justify-content-center" style="padding: 5% 5% 5% 8%;">
                    
                    <!-- Badge -->
                    <div style="display: inline-block; padding: 6px 18px; border: 1px solid rgba(255,133,0,0.3); border-radius: 50px; background-color: rgba(255,133,0,0.05); color: #ff8500; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; margin-bottom: 30px; width: fit-content; text-transform: uppercase;">
                        <span style="display: inline-block; width: 6px; height: 6px; background-color: #ff8500; border-radius: 50%; margin-right: 8px; vertical-align: middle;"></span>GMP-AYUSH CERTIFIED
                    </div>

                    <!-- Headings -->
                    <h1 style="font-size: clamp(2.5rem, 4vw, 4rem); font-weight: 800; line-height: 1.1; margin-bottom: 5px; color: #ff8500;">Quality Healthcare.</h1>
                    <h1 style="font-size: clamp(2.5rem, 4vw, 4rem); font-weight: 800; line-height: 1.1; margin-bottom: 25px; color: #111;">Trusted for Life.</h1>

                    <!-- Dash -->
                    <div style="width: 50px; height: 3px; background-color: #ff8500; margin-bottom: 30px;"></div>

                    <!-- Paragraph -->
                    <p style="font-size: 1.1rem; color: #555; max-width: 90%; margin-bottom: 40px; line-height: 1.6;">
                        Delivering high-quality, safe and effective healthcare solutions through innovation, quality and integrity.
                    </p>

                    <!-- Features Grid -->
                    <div class="d-flex flex-wrap" style="gap: 12px; margin-bottom: 50px;">
                        <div style="padding: 10px 15px; background: #fff; border: 1px solid #f0f0f0; border-radius: 8px; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02); color: #333;">
                            <i class="fas fa-leaf" style="color: #ff8500; margin-right: 10px;"></i> Plant-Based Ayurvedic
                        </div>
                        <div style="padding: 10px 15px; background: #fff; border: 1px solid #f0f0f0; border-radius: 8px; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02); color: #333;">
                            <i class="fas fa-shield-alt" style="color: #ff8500; margin-right: 10px;"></i> GMP Compliant
                        </div>
                        <div style="padding: 10px 15px; background: #fff; border: 1px solid #f0f0f0; border-radius: 8px; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02); color: #333;">
                            <i class="fas fa-check" style="color: #ff8500; margin-right: 10px;"></i> Natural Ingredients
                        </div>
                        <div style="padding: 10px 15px; background: #fff; border: 1px solid #f0f0f0; border-radius: 8px; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02); color: #333;">
                            <i class="fas fa-globe-asia" style="color: #ff8500; margin-right: 10px;"></i> Pan-India Distribution
                        </div>
                        <div style="padding: 10px 15px; background: #fff; border: 1px solid #f0f0f0; border-radius: 8px; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02); color: #333;">
                            <i class="fas fa-flask" style="color: #ff8500; margin-right: 10px;"></i> Certified Lab Tested
                        </div>
                        <div style="padding: 10px 15px; background: #fff; border: 1px solid #f0f0f0; border-radius: 8px; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02); color: #333;">
                            <i class="fas fa-truck" style="color: #ff8500; margin-right: 10px;"></i> Timely Delivery
                        </div>
                    </div>

                    <!-- Stats Row -->
                    <div class="d-flex flex-wrap" style="gap: 15px; max-width: 95%;">
                        <div class="flex-fill text-center" style="background: rgba(255,133,0,0.04); padding: 20px 10px; border-radius: 12px; border: 1px solid rgba(255,133,0,0.1);">
                            <h3 style="color: #ff8500; font-weight: 800; margin-bottom: 5px; font-size: 2rem;">200+</h3>
                            <p style="font-size: 0.7rem; color: #555; margin-bottom: 0; font-weight: 700; letter-spacing: 1px;">FMCG</p>
                        </div>
                        <div class="flex-fill text-center" style="background: rgba(255,133,0,0.04); padding: 20px 10px; border-radius: 12px; border: 1px solid rgba(255,133,0,0.1);">
                            <h3 style="color: #ff8500; font-weight: 800; margin-bottom: 5px; font-size: 2rem;">450+</h3>
                            <p style="font-size: 0.7rem; color: #555; margin-bottom: 0; font-weight: 700; letter-spacing: 1px;">OTC</p>
                        </div>
                        <div class="flex-fill text-center" style="background: rgba(255,133,0,0.04); padding: 20px 10px; border-radius: 12px; border: 1px solid rgba(255,133,0,0.1);">
                            <h3 style="color: #ff8500; font-weight: 800; margin-bottom: 5px; font-size: 2rem;">160+</h3>
                            <p style="font-size: 0.7rem; color: #555; margin-bottom: 0; font-weight: 700; letter-spacing: 1px;">PHARMA</p>
                        </div>
                        <div class="flex-fill text-center" style="background: rgba(255,133,0,0.04); padding: 20px 10px; border-radius: 12px; border: 1px solid rgba(255,133,0,0.1);">
                            <h3 style="color: #ff8500; font-weight: 800; margin-bottom: 5px; font-size: 2rem;">11K</h3>
                            <p style="font-size: 0.7rem; color: #555; margin-bottom: 0; font-weight: 700; letter-spacing: 1px;">SQ.FT.</p>
                        </div>
                    </div>
                </div>

                <!-- Right Images Content -->
                <div class="col-lg-6 position-relative p-0 d-none d-lg-flex" style="background: #f8f9fa;">
                    
                    <!-- Left tall image -->
                    <div class="w-50 h-100" style="padding-right: 4px;">
                        <div style="width: 100%; height: 100%; background-image: url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=800&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
                    </div>
                    
                    <!-- Right stacked images -->
                    <div class="w-50 h-100 d-flex flex-column" style="padding-left: 4px;">
                        <div class="h-50" style="padding-bottom: 4px;">
                            <div class="position-relative w-100 h-100" style="background-image: url('https://images.unsplash.com/photo-1596040033229-a9821ebd058d?q=80&w=800&auto=format&fit=crop'); background-size: cover; background-position: center;">
                                <div style="position: absolute; bottom: 25px; left: 25px; color: white; font-size: 0.75rem; font-weight: 700; letter-spacing: 2px;">
                                    <span style="display: inline-block; width: 25px; height: 2px; background: #ff8500; vertical-align: middle; margin-right: 12px;"></span>PURE NATURAL SPICES
                                </div>
                            </div>
                        </div>
                        <div class="h-50" style="padding-top: 4px;">
                            <div style="width: 100%; height: 100%; background-image: url('https://images.unsplash.com/photo-1597362925123-77861d3fbac7?q=80&w=800&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
                        </div>
                    </div>

                    <!-- Enquiry Now Button (Vertical) -->
                    <div style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); z-index: 10;">
                        <a href="contact-us.php" style="display: flex; align-items: center; justify-content: center; background: #ff8500; color: white; text-decoration: none; padding: 20px 12px; font-weight: 700; letter-spacing: 1px; writing-mode: vertical-rl; transform: rotate(180deg); border-radius: 8px 0 0 8px; font-size: 1rem; box-shadow: -4px 0 15px rgba(0,0,0,0.15); transition: background 0.3s;">
                            Enquiry Now
                        </a>
                    </div>
                </div>
                
            </div>
        </div>
        
      </section>

      <section class="what-we-do seo-header">
        <div class="container">
          <div class="row ">
           
            <div class="col-md-7 col-xl-6 ">'''

new_content = re.sub(r'</head>\s*<div class="col-md-7 col-xl-6 ">', replacement, content)

if new_content != content:
    with open(file_path, 'w', encoding='utf-8') as f:
        f.write(new_content)
    print('Replaced successfully')
else:
    print('Target not found in file! Here is the surrounding text:')
    print(content[content.find('</head>')-50:content.find('</head>')+150])
