<?php 
require_once __DIR__ . '/config.php'; 
require_once __DIR__ . '/includes/captcha.php'; 
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
$isLoggedIn = !empty($_SESSION['verified_phone']) || isset($_COOKIE['pdm_logged_in']);
$userFirstName = $_SESSION['user_first_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- CSS -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css?v=<?= @filemtime(__DIR__ . '/assets/css/bootstrap.min.css') ?: '1.0' ?>">
<link rel="stylesheet" href="sass/main.css?v=<?= @filemtime(__DIR__ . '/sass/main.css') ?: '1.0' ?>">
<link rel="stylesheet" href="assets/css/owl.carousel.css?v=<?= @filemtime(__DIR__ . '/assets/css/owl.carousel.css') ?: '1.0' ?>">
<link rel="stylesheet" href="assets/css/owl.theme.default.css?v=<?= @filemtime(__DIR__ . '/assets/css/owl.theme.default.css') ?: '1.0' ?>">
<link rel="stylesheet" href="assets/css/aos.css?v=<?= @filemtime(__DIR__ . '/assets/css/aos.css') ?: '1.0' ?>">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="images/favicon.svg">

    <style>
        .d-mob-none {
            display: none !important;
        }

        @media (min-width: 993px) {
            .header .menu > ul > li {
                margin-left: 16px !important;
            }
        }

        /* @media(max-width: 776px) {
      display: block !important;
    } */


        .header {
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 9999;
            background: #fff;
            /* Ensure the background covers content behind */
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            /* Optional subtle shadow */
        }

        /* Optional smooth transition for sticky effect */
        .header.sticky {
            transition: all 0.3s ease-in-out;
        }

        .coloumswidht {
            min-width: 800px !important;
        }

        .partnersec {
            min-width: 150px;
        }

        .partnersec::before {
            left: ;
        }




        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Hide arrows in Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        .leftmenu {
            left: 250% !important;
        }

        .leftmenu::before {
            left: 40% !important;
        }

        .kjhdsf {
            width: 100%;
            padding: 12px;
            border: 2px solid orange;
            border-radius: 8px;
            height: 35px;
            font-size: 16px;
        }



        .kigdfkjh {
            width: 100%;
            padding-left: 12px;
            padding-right: 12px;
            padding-top: 8px;
            padding-bottom: 8px;
            border: 2px solid orange;
            border-radius: 8px;
            height: auto;
            min-height: 45px;
            font-size: 16px;
        }

        .zmxncvo {
            font-size: 0.9rem;
            font-weight: 500;
            color: #212529;
            margin-bottom: 6px;
        }


        .label.zmxncvo {
            font-weight: bold;
        }

        .zxcmnqw label {
            font-size: 14px;
        }

        .woeiur {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        @media (max-width: 576px) {
            .woeiur {

                grid-template-columns: repeat(1, 1fr);
                gap: 0rem;
            }
        }

        .qwpoeir {
            position: relative;
        }

        .qweoiru {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            font-size: 1.2rem;
            color: black;
        }

        .zxcmnqw {
            display: flex;
            /*flex-direction: column;*/

        }

        .lkjhwer {
            margin-right: 8px;
        }

        .oiuwqer {
            width: 100%;
            border: 2px solid orange;
            border-radius: 8px;
            /*padding: 12px;*/
            resize: vertical;
            padding-left: 10px;
            font-size: 16px;
        }

        .asdkjwe {
            margin-top: -2px;
            background-color: orange;
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
            padding: 12px 32px;
            border-radius: 8px;
            border: none;
        }

        .asdkjwe:hover {
            background-color: darkorange;
        }

        .custom-form-container {
            width: 100%;
            max-width: 540px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            /*overflow-y: auto;*/
        }

        .form-wrapper {
            display: flex;
            justify-content: center;
        }

        /* Close button */
        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: black;
            cursor: pointer;
        }

        .close-btn:hover {
            color: red;
        }

        .hlobhaishb {
            padding: 3px 30px !important;
        }
        
        /* ================= LOGO FIX ================= */

.logo {
    display: flex;
    align-items: center;
}

.site-logo {
    height: 65px;       /* Perfect desktop size */
    width: auto;
    object-fit: contain;
}

/* Header height balance */
.header {
    padding: 10px 30px !important;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .site-logo {
        height: 50px;
    }
}

       @media (max-width: 992px) {
    .header {
        padding: 10px 15px !important;
    }

    .site-logo {
        height: 45px;
    }
} 


@media (max-width: 992px) {

    .menu-main {
        flex-direction: column;
    }

    .sub-menu {
        position: relative !important;
        width: 100% !important;
        min-width: 100% !important;
        box-shadow: none !important;
    }

    .sub-menu .row {
        display: flex;
        flex-direction: column;
    }

    .sub-menu .col-md-3,
    .sub-menu .col-md-6 {
        width: 100% !important;
        max-width: 100% !important;
    }

    .menu-item-has-children > a {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
}

@media (max-width: 992px) {
    .sub-menu {
        max-height: 70vh;
        overflow-y: auto;
    }
}

@media (max-width: 992px) {

    .menu {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: #fff;
        z-index: 99999;
        overflow-y: auto;
    }

}

@media (max-width: 992px) {
    body {
        overflow-x: hidden;
    }
}
        @media (max-width: 992px) {

    body, html {
        margin: 0;
        padding: 0;
    }

    .banner-sec {
        margin: 0 !important;
        padding: 0 !important;
    }
}

        @media (min-width: 993px) {
            /* Force all menu items to be inline in one line */
            .header .menu > ul {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                align-items: center !important;
                justify-content: flex-start !important;
                margin: 0 !important;
                padding: 0 !important;
                list-style: none !important;
                width: 100% !important;
            }
            /* Reduce spacing and font sizes slightly so they fit without wrapping */
            .header .menu > ul > li {
                margin-left: 14px !important;
                margin-right: 14px !important;
                white-space: nowrap !important;
            }
            .header .menu > ul > li:first-child {
                margin-left: 60px !important;
            }
            .header .menu > ul > li.menu-item-user {
                margin-left: auto !important;
            }
            .header .menu > ul > li > a {
                font-size: 14px !important; /* Elegant typography size */
                padding: 5px 0 !important;
            }
            /* Adjust header items to give menu more room */
            .header {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 60px !important;
                flex-wrap: nowrap !important;
                padding: 10px 40px !important;
            }
            .header .item-left {
                flex-shrink: 0 !important;
            }
            .header .item-center {
                flex-grow: 0 !important;
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
                width: auto !important;
            }
            .header .menu {
                width: 100% !important;
            }
            .header .menu > ul > li .sub-menu.leftmenu {
                left: -250px !important;
                right: auto !important;
                transform: none !important;
                width: 950px !important;
                min-width: 950px !important;
                max-width: 950px !important;
                background: #b1e5b8 !important;
                border-radius: 15px !important;
                padding: 30px !important;
                box-sizing: border-box !important;
            }
            .service-dropdown-row {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                width: 100% !important;
                margin: 0 -15px !important;
                padding: 0 !important;
                justify-content: space-between !important;
            }
            .service-dropdown-row > .col-md-3 {
                flex: 0 0 25% !important;
                width: 25% !important;
                max-width: 25% !important;
                box-sizing: border-box !important;
                padding: 0 15px !important;
                margin: 0 !important;
            }
            .header .menu > ul > li .sub-menu li,
            .header .menu > ul > li .sub-menu a {
                white-space: normal !important;
            }
        }
        
        .header .menu > ul > li .sub-menu.leftmenu::before {
            left: 40px !important;
            transform: translateX(-50%) !important;
        }
        
        .header .menu > ul > li .sub-menu.leftmenu ul li {
            padding-top: 4px !important;
            margin-bottom: 4px !important;
        }
        
        .header .menu > ul > li .sub-menu.leftmenu ul li a {
            padding: 2px 0 !important;
        }
    </style>
    <?php if (pdm_recaptcha_enabled()): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body, p, h1, h2, h3, h4, h5, h6, a, span, div, li, ul, input, button, select, textarea, label {
            font-family: 'Inter', sans-serif !important;
        }
    </style>
</head>

<body>
    <section class="banner-sec seo-header common-banner-sec ">
        <header class="header hlobhaishb" style="position: relative; z-index: 999; display: flex; justify-content: center; align-items: center; gap: 15px; width: 100%; max-width: 100vw; box-sizing: border-box; padding: 0 10px;">
            <div class="header-item item-left">
                <div class="logo">
    <a href="/">
        <img src="images/pflogo.png" alt="PerformDigi Monetize" class="site-logo" style="max-height: 55px; max-width: 160px; object-fit: contain; margin-left: 20px;">
    </a>
</div>

            </div>

            <!-- menu start here -->
            <div class="header-item item-center">
                <div class="menu-overlay"></div>
                <nav class="menu">
                    <div class="mobile-menu-head">
                        <div class="go-back"><i class="fa fa-angle-left"></i></div>
                        <div class="current-menu-title"></div>
                        <div class="mobile-menu-close">&times;</div>
                    </div>
                    <div id="inline-search-container" style="display:none; width: 100%; align-items: center; justify-content: center; gap: 15px; padding: 0 20px;">
                        <form id="search-popup" action="search.php" method="GET" style="width:100%; max-width: 650px; background:#fff; padding: 8px 20px; border-radius: 50px; display:flex; align-items:center; border: 1px solid #7a9c8b;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#555" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:10px;">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" name="q" id="inline-search-input" placeholder="Search services, courses, certificates..." style="flex:1; font-size:15px; padding: 5px 0; border:none; outline:none; color:#333; background: transparent;" required />
                        </form>
                        <button type="button" id="inline-search-close" onclick="closeInlineSearch(event)" style="background:none; border:none; font-size:28px; font-weight: 300; line-height: 1; cursor:pointer; color:#333; display: flex; align-items: center; justify-content: center; padding: 0 10px;">&times;</button>
                    </div>
                    <ul id="main-nav-menu" class="menu-main" style="display:flex; justify-content:center; align-items:center;">




                        <li class="menu-item-has-children"> <a href="service.php">Service<i
                                    class="fa fa-angle-down"></i></a>
                            <div class="sub-menu single-column-menu leftmenu" style="min-width: 1050px !important; max-width: 1050px !important; left: 0 !important; right: auto !important; transform: none !important; background: #b1e5b8 !important; border-radius: 15px !important; padding: 30px !important; box-sizing: border-box !important;">
                                <div class="row service-dropdown-row" style="display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; width: 100% !important; margin: 0 !important; padding: 0 !important; justify-content: space-between !important; gap: 15px !important;"> <!-- Column 1 -->
                                    <div class="col-md-3" style="flex: 1 !important; box-sizing: border-box !important; margin: 0 !important; padding: 0 10px !important;"> <a href="digital-marketing.php" class="menu-item"> <span
                                                class="black-text menu-head"
                                                style="font-size:14px;font-weight:bold;display:flex;align-items:center;margin-bottom:-10px;">
                                                <img src="header-icon-img/digital-marketing.png" alt=""
                                                    class="rounded me-3" style="margin-right:10px;" /> Digital
                                                Marketing </span> </a>
                                        <ul class="ms-4"
                                            style="font-size:12.5px;line-height:22px;text-align:left;list-style-type:disc;margin-left:20px;padding-left:5px;">
                                            <li><a href="social-media-optimization.php" class="padcol">Social Media
                                                    Optimization (SMO Services)</a></li>
                                            <li><a href="organic-social-media-growth.php" class="padcol">Organic Social
                                                    Media Growth</a></li>
                                            <li><a href="services-seo.php" class="padcol">SEO Services (Website SEO,
                                                    Local SEO, YouTube SEO)</a></li>
                                            <li><a href="pay-per-click.php" class="padcol">Pay-Per-Click (PPC
                                                    Management)</a></li>
                                            <li><a href="google-ads-management.php" class="padcol">Google Ads
                                                    Management</a></li>
                                            <li><a href="meta-ads.php" class="padcol">Facebook & Instagram Ads (Meta
                                                    Ads)</a></li>
                                            <li><a href="youtube-ads-service.php" class="padcol">YouTube Ads
                                                    Services</a></li>
                                            <li><a href="lead-generation-service.php" class="padcol">Lead Generation
                                                    Services</a></li>

                                        </ul>
                                    </div>
                                    <div class="col-md-3" style="flex: 1 !important; box-sizing: border-box !important; margin: 0 !important; padding: 0 10px !important;"> <a href="website-development.php" class="menu-item"> <span
                                                class="black-text menu-head"
                                                style="font-size:14px;font-weight:bold;display:flex;align-items:center;margin-bottom:-10px;">
                                                <img src="header-icon-img/website-development.png" alt=""
                                                    class="rounded me-3" style="margin-right:10px;" /> Website
                                                Development </span> </a>
                                        <ul class="ms-4"
                                            style="font-size:12.5px;line-height:22px;text-align:left;list-style-type:disc;margin-left:20px;padding-left:5px;">
                                            <li><a href="ecommerce-web-development.php"
                                                    class="text-decoration-none text-black padcol">Ecommerce Website
                                                    Development</a></li>
                                            <li><a href="shopify-web-development.php"
                                                    class="text-decoration-none text-black padcol">Shopify Website
                                                    Development</a></li>
                                            <li><a href="wordpress-web-development.php"
                                                    class="text-decoration-none text-black padcol">WordPress Website
                                                    Development</a></li>
                                            <li><a href="custom-web-development.php"
                                                    class="text-decoration-none text-black padcol">Custom Website Design
                                                    and Development</a></li>

                                        </ul>
                                    </div> <!-- Column 2 -->
                                    <div class="col-md-3" style="flex: 1 !important; box-sizing: border-box !important; margin: 0 !important; padding: 0 10px !important;"> <a href="app-development.php" class="menu-item"> <span
                                                class="black-text menu-head"
                                                style="font-size:14px;font-weight:bold;display:flex;align-items:center;margin-bottom:-10px;">
                                                <img src="header-icon-img/app-development.png" alt=""
                                                    class="rounded me-3" style="margin-right:10px;" /> App Development
                                            </span> </a>
                                        <ul class="ms-4"
                                            style="font-size:12.5px;line-height:22px;text-align:left;list-style-type:disc;margin-left:20px;padding-left:5px;">
                                            <li> <a href="mobile-app-development.php" class="padcol">Mobile App
                                                    Development</a> </li>
                                            <li> <a href="business-app-solutions.php" class="padcol">Business App
                                                    Solutions</a> </li>

                                        </ul> <a href="creative-services.php" class="menu-item"> <span
                                                class="black-text menu-head"
                                                style="font-size:14px;font-weight:bold;display:flex;align-items:center;margin-bottom:-10px;margin-top:15px;">
                                                <img src="header-icon-img/creative-service.png" alt=""
                                                    class="rounded me-3" style="margin-right:10px;" /> Creative
                                                Services </span> </a>
                                        <ul class="ms-4"
                                            style="font-size:12.5px;line-height:22px;text-align:left;list-style-type:disc;margin-left:20px;padding-left:5px;">
                                            <li> <a href="product-photography-shoots.php" class="padcol">Product
                                                    Photography & Shoots</a></li>
                                            <li> <a href="graphic-design-services.php" class="padcol">Graphic Design
                                                    Services</a></li>
                                            <li> <a href="video-editing-services.php" class="padcol">Vedio Editing
                                                    Services</a></li>
                                        </ul>
                                    </div> <!-- Column 3 -->
                                    <div class="col-md-3" style="flex: 1 !important; box-sizing: border-box !important; margin: 0 !important; padding: 0 10px !important;"> <a href="e-commerce-services.php" class="menu-item"> <span
                                                class="black-text menu-head"
                                                style="font-size:14px;font-weight:bold;display:flex;align-items:center;margin-bottom:-10px;">
                                                <img src="header-icon-img/E-commerce-services.png" alt=""
                                                    class="rounded me-3" style="margin-right:10px;" /> E-commerce
                                                Services </span> </a>
                                        <ul class="ms-4"
                                            style="font-size:12.5px;line-height:22px;text-align:left;list-style-type:disc;margin-left:20px;padding-left:5px;">
                                            <li><a href="amazon-management.php" class="padcol">Amazon Management</a>
                                            </li>
                                            <li><a href="flipkart-management.php" class="padcol">Flipkart Management</a>
                                            </li>
                                            <li><a href="meesho-management.php" class="padcol">Messho Management</a>
                                            </li>
                                            <li><a href="jiomart-management.php" class="padcol">JioMart Managemnt</a>
                                            </li>
                                        </ul>
                                        <a href="aerospace-partnership-landing.html" class="menu-item"> <span
                                                class="black-text menu-head"
                                                style="font-size:14px;font-weight:bold;display:flex;align-items:center;margin-bottom:-10px;margin-top:15px;">
                                                <img src="header-icon-img/creative-service.png" alt=""
                                                    class="rounded me-3" style="margin-right:10px;" /> Aerospace Services </span> </a>
                                        <ul class="ms-4"
                                            style="font-size:12.5px;line-height:22px;text-align:left;list-style-type:disc;margin-left:20px;padding-left:5px;">
                                            <li> <a href="aviation-manufactors.php" class="padcol"> Aviation Component Manufacturers</a></li>
                                            <li> <a href="defense-contractors.php" class="padcol">Defense Contractors</a></li>
                                            <li> <a href="aerospace-evtol.php" class="padcol">Aerospace Startups & eVTOL</a></li>
                                             <li> <a href="tier-suppliers-marketing.php" class="padcol">Tier 1 & Tier 2 Suppliers</a></li>
                                        </ul>




                                    </div>
                                </div>
                            </div>
                        </li>



                        <li class="menu-item-has-children">
                            <a href="digital-marketing-for.php">Digital Marketing For <i
                                    class="fa fa-angle-down"></i></a>
                            <div class="sub-menu single-column-menu coloumswidht">
                                <div class="row">

                                    <!-- Column 1 -->
                                    <div class="col-md-6">
                                        <ul>
                                            <li class="menu-item-has-children">
                                                <a href="small-businesses.php">
                                                    <div class="menu-list-icon">
                                                        <img src="header-icon-img/small-business.png" alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Small Businesses</p>
                                                    </div>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="shark-tank-brands.php">
                                                    <div class="menu-list-icon">
                                                        <img src="header-icon-img/shark-tank-brands.png" alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Shark Tank Brands</p>
                                                    </div>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="retail-and-ecommerce-stores.php">
                                                    <div class="menu-list-icon">
                                                        <img src="header-icon-img/retail-&-commerce-stores.png"
                                                            alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Retails & Ecommerce Store</p>
                                                    </div>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="manufacturers-and-wholesalers.php">
                                                    <div class="menu-list-icon">
                                                        <img src="header-icon-img/manufacturers-wholesalers.png"
                                                            alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Manufacturers & Wholesalers</p>
                                                    </div>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="doctors-&-clinics.php">
                                                    <div class="menu-list-icon">
                                                        <img src="headre/Doctor.png" alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Doctors & Clinic</p>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="health-and-wellness-industry-marketing.php">
                                                    <div class="menu-list-icon">
                                                        <img src="header-icon-img/healthwell.png" alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Health & Wellness Industry
                                                            Marketing</p>
                                                    </div>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                    <!-- Column 2 -->
                                    <div class="col-md-6">
                                        <ul>
                                            <li>
                                                <a href="hospital.php">
                                                    <div class="menu-list-icon">
                                                        <img src="headre/hospital.png" alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Hospitals</p>
                                                    </div>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="chartered-accountants.php">
                                                    <div class="menu-list-icon">
                                                        <img src="header-icon-img/chartered-accountants.png" alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Chartered Accountant</p>
                                                    </div>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="restaurants-and-cafes.php">
                                                    <div class="menu-list-icon">
                                                        <img src="header-icon-img/restaurants-cafes.png" alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Restaurants & Cafes</p>
                                                    </div>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="furniture-and-interior-brands.php">
                                                    <div class="menu-list-icon">
                                                        <img src="headre/furniture.png" alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Furniture and Interior Brands
                                                        </p>
                                                    </div>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="jewellery-and-fashion-marketing-services.php">
                                                    <div class="menu-list-icon">
                                                        <img src="header-icon-img/jewellery23.png" alt="" />
                                                    </div>
                                                    <div class="list-txt">
                                                        <p class="black-text menu-head">Jewellery and Fashion Marketing
                                                            Brands</p>
                                                    </div>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </li>
                        <li class="menu-item-has-children">

                            <a href="portfolio-case-study.php">Case Studies <i
                                    class="fa fa-angle-down"></i></a>
                            <div class="sub-menu single-column-menu">
                                <div class="row">
                                    <ul>

                                        <li class="menu-item-has-children">
                                            <a href="client-work-samples.php">
                                                <div class="menu-list-icon">
                                                    <img src="header-icon-img/clint-works-samples.png" alt="" />
                                                </div>
                                                <div class="list-txt">
                                                    <p class="black-text menu-head">Clients Work Samples</p>
                                                </div>
                                            </a>
                                        </li>





                                        <li class="menu-item-has-children">
                                            <a href="before-and-after-campaign-results.php">
                                                <div class="menu-list-icon">
                                                    <img src=" header-icon-img/before-and-after.png" alt="" />
                                                </div>
                                                <div class="list-txt">
                                                    <p class="black-text menu-head">Before & After Campaign Results</p>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="website-and-app-demos.php">
                                                <div class="menu-list-icon">
                                                    <img src="header-icon-img/website-app-demo.png" alt="" />
                                                </div>
                                                <div class="list-txt">
                                                    <p class="black-text menu-head">Website and App Demos</p>
                                                </div>
                                            </a>

                                        </li>
                                        <li>
                                            <a href="product-shoots-case.php">
                                                <div class="menu-list-icon">
                                                    <img src="header-icon-img/24.png" alt="" />
                                                </div>
                                                <div class="list-txt">
                                                    <p class="black-text menu-head">
                                                        Products Shoots Showcase
                                                    </p>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>

                                </div>
                            </div>




                        </li>

                        <li class="menu-item-has-children">

                            <a>In House Project <i class="fa fa-angle-down"></i></a>
                            <div class="sub-menu single-column-menu " style="min-width:150px;">
                                <div class="row">
                                    <ul>

                                        <li class="menu-item-has-children">
                                            <a href="https://serverfacts.com/">
                                                <div class="menu-list-icon">
                                                    <img src="our-partner/1.png" alt="" />
                                                </div>
                                                <div class="list-txt">
                                                    <p class="black-text menu-head">Serverfacts</p>
                                                </div>
                                            </a>
                                        </li>






                                        <li>
                                            <a href="https://rohiniservice.com/">
                                                <div class="menu-list-icon">
                                                    <img src="our-partner/2.png" alt="" />
                                                </div>
                                                <div class="list-txt">
                                                    <p class="black-text menu-head">
                                                        Rohini Service
                                                    </p>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="https://spacebrokers.in/">
                                                <div class="menu-list-icon">
                                                    <img src="our-partner/3.png" alt="" />
                                                </div>
                                                <div class="list-txt">
                                                    <p class="black-text menu-head">
                                                        spacebrokers
                                                    </p>
                                                </div>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="https://performdigi.in/">
                                                <div class="menu-list-icon">
                                                    <img src="our-partner/4.png" alt="" />
                                                </div>
                                                <div class="list-txt">
                                                    <p class="black-text menu-head">
                                                        Performdigi
                                                    </p>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="https://upkit.in/?srsltid=AfmBOopJF9Opkq2QOFetAR5VLl9KatSFgI6MceWEB_TRKqtKbgnguj6g">
                                                <div class="menu-list-icon">
                                                    <img src="our-partner/5.png" alt="" onerror="this.style.display='none'" />
                                                </div>
                                                <div class="list-txt">
                                                    <p class="black-text menu-head">
                                                        Upkit
                                                    </p>
                                                </div>
                                            </a>
                                        </li>






                                    </ul>

                                </div>
                            </div>




                        </li>
                        <li>
                            <a href="requirements.php" title="Project Requirements" style="display: flex; align-items: center; justify-content: center; height: 100%;">
                                <span style="font-weight: 600; color: #212529; text-transform: uppercase; font-size: 15px; padding: 0 10px;">Requirement</span>
                            </a>
                        </li>
                        
                        <!-- Search Button -->
                        <li class="menu-item-search" style="position: relative; display: flex; align-items: center; margin-left: 10px;">
                            <button id="menu-search-btn" onclick="openInlineSearch(event)"
                                style="width: 40px; height: 40px; border-radius: 50%; background-color: #f1f3f5; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </button>
                        </li>

                        <?php if ($isLoggedIn): ?>
                        <li class="menu-item-has-children menu-item-user">
                            <a href="javascript:void(0)" style="display: flex; align-items: center; gap: 4px;">
                                <i class="fas fa-user-circle" style="font-size: 20px; color: #053c7d;"></i>
                                <i class="fa fa-angle-down" style="font-size: 12px;"></i>
                            </a>
                            <div class="sub-menu single-column-menu" style="min-width: 180px; padding: 5px 0; border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); border: 1px solid #eaeaea;">
                                <div class="row">
                                    <ul style="padding: 0; margin: 0; list-style: none;">
                                        <li style="border-bottom: 1px solid #f0f0f0;">
                                            <a href="profile.php" style="pointer-events: none; padding: 0;">
                                                <div class="list-txt" style="display: flex; align-items: center; padding: 12px 18px 12px 24px;">
                                                    <i class="fas fa-hand-sparkles" style="width: 26px; text-align: left; color: #053c7d; margin-right: 14px; font-size: 18px;"></i>
                                                    <p class="black-text menu-head" style="margin: 0; font-weight: 700; color: #333; font-size: 15px;">Hi, <?= htmlspecialchars($userFirstName) ?></p>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="profile.php" style="padding: 0; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8f9fa'" onmouseout="this.style.backgroundColor='transparent'">
                                                <div class="list-txt" style="display: flex; align-items: center; padding: 12px 18px 12px 24px;">
                                                    <i class="fas fa-user-cog" style="width: 26px; text-align: left; color: #053c7d; margin-right: 14px; font-size: 18px;"></i>
                                                    <p class="black-text menu-head" style="margin: 0; font-size: 15px; color: #333;">My Profile</p>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="logout.php" style="padding: 0; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8f9fa'" onmouseout="this.style.backgroundColor='transparent'">
                                                <div class="list-txt" style="display: flex; align-items: center; padding: 12px 18px 12px 24px;">
                                                    <i class="fas fa-sign-out-alt" style="width: 26px; text-align: left; color: #053c7d; margin-right: 14px; font-size: 18px;"></i>
                                                    <p class="black-text menu-head" style="margin: 0; font-size: 15px; color: #333;">Logout</p>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <?php else: ?>
                        <li style="display: flex; align-items: center;">
                            <a href="login.php" style="display: flex !important; align-items: center; justify-content: center; height: auto !important; padding: 8px 24px !important; border-radius: 50px !important; color: #053c7d; border: 2px solid #053c7d; font-weight: 700; text-transform: uppercase; font-size: 14px; line-height: normal !important;">Login</a>
                        </li>
                        <li style="display: flex; align-items: center; margin-left: 15px !important;">
                            <a href="login.php" style="display: flex !important; align-items: center; justify-content: center; height: auto !important; padding: 8px 24px !important; border-radius: 50px !important; color: white; background-color: #ff8500; border: 2px solid #ff8500; font-weight: 700; text-transform: uppercase; font-size: 14px; line-height: normal !important;">Sign Up</a>
                        </li>
                        <?php endif; ?>

                        <!-- INLINE SEARCH SCRIPT -->
                        <script>
                            function openInlineSearch(event) {
                                if(event) event.stopPropagation();
                                const inlineSearchContainer = document.getElementById('inline-search-container');
                                const mainNavMenu = document.getElementById('main-nav-menu');
                                const searchInput = document.getElementById('inline-search-input');
                                if(mainNavMenu) mainNavMenu.style.display = 'none';
                                if(inlineSearchContainer) inlineSearchContainer.style.display = 'flex';
                                if(searchInput) searchInput.focus();
                            }
                            
                            function closeInlineSearch(event) {
                                if(event) event.stopPropagation();
                                const inlineSearchContainer = document.getElementById('inline-search-container');
                                const mainNavMenu = document.getElementById('main-nav-menu');
                                if(inlineSearchContainer) inlineSearchContainer.style.display = 'none';
                                if(mainNavMenu) mainNavMenu.style.display = 'flex';
                            }
                        </script>









                        <li class="d-mob-none">
                            <a href="tel:+919650234073" class="top-phone">
                                <img src="images/phone.svg" width="23" />
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>
            <div class="mobile-top">
                <div class="mob-phone d-lg-none d-block mr-2">
                    <a href="tel:+919650234073" onclick="dataLayer.push({'event': 'call-click'});" class="top-phone">
                        <img src="images/phone.svg" width="23">
                    </a>
                </div>
                <div class="mobile-menu-trigger">
                    <span></span>
                </div>
            </div>
        </header>


    </section>

    <style>
        /* Make modal responsive */
        .modal-dialog {
            max-width: 900px;
            width: 100%;
            margin: 1.75rem auto;
        }

        /* Allow vertical scrolling */
        .modal {
            overflow-y: auto !important;
        }

        /* Two-column layout */
        .woeiur {
            display: flex;
            gap: 15px;
        }

        .woeiur>div {
            width: 50%;
        }

        /* MOBILE FIX */
        @media (max-width: 768px) {

            .modal-content {
                padding: 10px;
            }

            .modal-dialog {
                max-width: 95% !important;
                margin: 20px auto !important;
            }

            .modal-body {
                padding: 10px !important;
            }

            .woeiur {
                flex-direction: column;
            }

            .woeiur>div {
                width: 100% !important;
            }

            .kigdfkjh,
            .kjhdsf,
            .oiuwqer {
                width: 100% !important;
            }

            .left.talkto-exp-page {
                padding: 10px !important;
            }

            .usr-img img {
                width: 60px !important;
                height: 60px !important;
                object-fit: cover;
            }

            .bot-logos img {
                width: 60px !important;
            }
        }

        /* Very small screens */
        @media (max-width: 480px) {
            .modal-dialog {
                max-width: 100% !important;
                margin: 0;
                padding: 0 10px;
            }
        }
    </style>



    <div class="modal fade" id="tteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        style="margin-top:50px;" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-0">
                 








                    <div class="form-wrapper" id="formContainer">
                        <form id="serviceFormMain" class="custom-form-container" method="post">

                            <div class="woeiur mt-3">
                                <div>
                                    <input id="firstName" name="firstName" type="text" required class="kjhdsf mb-3"
                                        placeholder="First Name">
                                </div>
                                <div>
                                    <input id="lastName" name="lastName" type="text" required class="kjhdsf mb-3"
                                        placeholder="Last Name">
                                </div>
                            </div>

                            <div class="woeiur">
                                <div>
                                    <input id="email" name="email" type="email" required class="kigdfkjh mb-3"
                                        placeholder="Email Address">
                                </div>
                                <div>
                                    <input id="phone" name="phone" type="tel" required class="kigdfkjh mb-3"
                                        placeholder="Phone Number">
                                </div>
                            </div>

                            <fieldset>
                                <legend class="zmxncvo">What services are you looking for? <span
                                        class="text-danger">*</span></legend>

                                <div class="zxcmnqw">
                                    <div style="margin-right: 15px;">
                                        <label><input name="services[]" type="checkbox"
                                                value="Business Website Designing"> Business Website
                                            Designing</label><br>
                                        <label><input name="services[]" type="checkbox"
                                                value="Ecommerce Website Development"> Ecommerce Website
                                            Development</label><br>
                                        <label><input name="services[]" type="checkbox" value="Lead Generation"> Lead
                                            Generation</label><br>
                                        <label><input name="services[]" type="checkbox" value="Ecommerce Marketing">
                                            Ecommerce Marketing</label>
                                    </div>

                                    <div>
                                        <label><input name="services[]" type="checkbox"
                                                value="Search Engine Optimisation"> Search Engine
                                            Optimisation</label><br>
                                        <label><input name="services[]" type="checkbox" value="Social Media Marketing">
                                            Social Media Marketing</label><br>
                                        <label><input name="services[]" type="checkbox"
                                                value="Google Ads / PPC Management"> Google Ads / PPC
                                            Management</label><br>
                                        <label><input name="services[]" type="checkbox" value="Influencer Marketing">
                                            Influencer Marketing</label>
                                    </div>
                                </div>
                            </fieldset>

                            <div class="mb-2">
                                <label class="zmxncvo">Additional Details <span class="text-danger">*</span></label>
                                <textarea id="details" name="details" required class="oiuwqer"></textarea>
                            </div>

                            <?php $suffix = '_header'; include __DIR__ . '/includes/captcha-field.php'; ?>
                            <?php if (pdm_recaptcha_enabled()): ?>
                            <?php $recaptchaCallback = 'pdmEnableHeaderSubmit'; include __DIR__ . '/includes/recaptcha-field.php'; ?>
                            <?php endif; ?>

                            <button type="submit" id="headerSubmitBtn" <?= pdm_captcha_enabled() ? 'disabled' : '' ?> class="asdkjwe">
                                Send Message
                            </button>

                        </form>
                    </div>



                    <!-- ============= AJAX SUBMISSION CODE ============= -->





                    <script>
                        document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") {
        document.getElementById('search-overlay').style.display = 'none';
    }
});

                    </script>


                </div>

            </div>
        </div>
    </div>


    <!--<script src="https://www.google.com/recaptcha/api.js" async defer></script>-->
    <script src="assets/js/tweenmax.min.js"></script>
    <!--<script src='assets/js/jquery.min.js'></script>-->
    <script src="assets/js/jquery-migrate-3.0.0.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/chart.js"></script>
    <script src="assets/js/ScrollMagic.min.js"></script>
    <script src="assets/js/animation.gsap.min.js"></script>
    <script src="assets/js/debug.addIndicators.min.js"></script>
    <script src='assets/js/owl.carousel.js'></script>
    <script src='assets/js/aos.js'></script>
    <script src='assets/js/custom.js'></script>
    <script src='assets/js/menu.js'></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/typed.min.js"></script>
    <script src="assets/js/jquery.easypiechart.min.js"></script>
    <script src="assets/js/SmoothScroll.min.js"></script>
    <script type="text/javascript"></script>
    <?php if (empty($GLOBALS['pdm_jquery_loaded'])): ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?php $GLOBALS['pdm_jquery_loaded'] = true; endif; ?>
    <script>
        function pdmEnableHeaderSubmit() {
            var btn = document.getElementById('headerSubmitBtn');
            if (btn) {
                btn.disabled = false;
            }
        }

        const PDM_USE_GOOGLE_CAPTCHA = <?= pdm_recaptcha_enabled() ? 'true' : 'false' ?>;
        const PDM_USE_STATIC_CAPTCHA = <?= (pdm_captcha_enabled() && pdm_captcha_mode() !== 'google') ? 'true' : 'false' ?>;

        $(function () {
            $('#serviceFormMain').on('submit', function(e) {
            e.preventDefault();

             let captchaResponse = '';
             if (PDM_USE_GOOGLE_CAPTCHA) {
                 if (typeof grecaptcha !== 'undefined') {
                     captchaResponse = grecaptcha.getResponse();
                 }
                 if (!captchaResponse) {
                     alert("Please verify you are not a robot.");
                     return;
                 }
             }

             if (PDM_USE_STATIC_CAPTCHA && !$('#static_human_check_header').is(':checked')) {
                 alert('Please confirm you are not a robot.');
                 return;
             }

             let selectedServices = [];
             $('#serviceFormMain input[name="services[]"]:checked').each(function() {
                 selectedServices.push($(this).val());
             });

             let formData = {
                 firstName: $('#serviceFormMain [name="firstName"]').val(),
                 lastName: $('#serviceFormMain [name="lastName"]').val(),
                 email: $('#serviceFormMain [name="email"]').val(),
                 phone: $('#serviceFormMain [name="phone"]').val(),
                 services: selectedServices,
                 details: $('#serviceFormMain [name="details"]').val(),
                 'g-recaptcha-response': captchaResponse,
                 static_human_check: PDM_USE_STATIC_CAPTCHA ? '1' : '',
                 pdm_captcha_token: $('#serviceFormMain input[name="pdm_captcha_token"]').val() || ''
            };

             $.ajax({
                 url: 'mailer.php',
                 type: 'POST',
                 dataType: 'json',
                 data: formData,
                 success: function(response) {
                     if (response.success) {
                         window.location.href = 'thank_you.php';
                         $('#serviceFormMain')[0].reset();
                         if (PDM_USE_GOOGLE_CAPTCHA && typeof grecaptcha !== 'undefined') {
                             grecaptcha.reset();
                         }
                     } else {
                     alert("Error: " + (response.error || "Unable to send message."));
                     $('#headerSubmitBtn').prop('disabled', false);
                     }
                 },
                 error: function(xhr, status, error) {
                    var msg = error;
                    try {
                        var j = JSON.parse(xhr.responseText);
                        msg = j.error || xhr.responseText;
                    } catch (err) {}
                    alert("Request failed: " + msg);
                    $('#headerSubmitBtn').prop('disabled', false);
                 }
             });
            });

            $('#closeFormBtn').on('click', function () {
                $('#tteModal').hide();
            });
        });
    </script>
    <script>
        function enableSubmitBtn() {
            pdmEnableHeaderSubmit();
        }
    </script>



</body>

</html>
