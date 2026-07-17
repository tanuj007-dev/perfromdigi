<?php 
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
require_once __DIR__ . '/config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Thank You - PerformDigi Monetize</title>
    <link rel="icon" type="image/x-icon" href="images/fav.jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root {
            --primary-color: #053c7d;
            --accent-color: #ff8500;
            --background-gradient: linear-gradient(135deg, #f4f7ff 0%, #fff5eb 100%);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--background-gradient);
            overflow: hidden;
            padding: 20px;
        }
        .thank-you-card {
            position: relative;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            max-width: 550px;
            width: 100%;
            padding: 50px 30px;
            text-align: center;
            box-shadow: 0 8px 40px rgba(0,0,0,0.12);
            animation: fadeIn 1s ease forwards;
            z-index: 1;
        }
        .logo { width: 160px; margin-bottom: 25px; }
        .check-icon {
            font-size: 80px;
            color: var(--accent-color);
            margin-bottom: 20px;
            animation: pop 0.6s ease forwards;
        }
        h1 { font-size: 2.2em; margin-bottom: 15px; color: var(--primary-color); }
        p { font-size: 1.1em; color: #555; margin-bottom: 30px; line-height: 1.6; }
        
        .btn-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .home-btn {
            display: inline-block;
            padding: 14px 40px;
            background: linear-gradient(45deg, #ff8500, #e67300);
            color: #fff;
            text-decoration: none;
            font-size: 1em;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(255, 133, 0, 0.35);
        }
        .home-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 133, 0, 0.45);
        }
        
        .whatsapp-btn {
            display: inline-block;
            padding: 14px 25px;
            background: linear-gradient(45deg, #25D366, #128C7E);
            color: #fff;
            text-decoration: none;
            font-size: 1em;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(37, 211, 102, 0.35);
        }
        .whatsapp-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.45);
        }

        .confetti-piece {
            position: fixed;
            width: 10px;
            height: 10px;
            opacity: 0.7;
            animation: confetti 5s linear infinite;
            pointer-events: none;
            z-index: 0;
        }
        @keyframes confetti {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(700px) rotate(360deg); opacity: 0; }
        }
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes pop {
            0% { transform: scale(0); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        @media (max-width: 600px) {
            .thank-you-card { padding: 35px 20px; }
            h1 { font-size: 1.8em; }
            .check-icon { font-size: 60px; }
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
    <div id="confetti-wrapper"></div>
    <div class="thank-you-card">
        <img src="images/pflogo.png" alt="PerformDigi Monetize" class="logo" onerror="this.src='images/new-logo.png'" />
        <div class="check-icon"><i class="fas fa-check-circle"></i></div>
        <h1>Thank You!</h1>
        <p>We have received your enquiry successfully. Our team will get back to you soon — usually within 24 hours on business days.</p>
        
        <div class="btn-container">
            <a href="<?php echo pdm_is_local() ? 'index.php' : 'https://performdigimonetize.com/'; ?>" class="home-btn">Back to Home</a>
            <a href="https://api.whatsapp.com/send?phone=919650234073&text=Hey%20Performdigi%20Monetize%20%2C%20We%20have%20submitted%20all%20the%20details%20on%20the%20website%20please%20review%20and%20we%20can%20start%20the%20work" class="whatsapp-btn" target="_blank"><i class="fab fa-whatsapp"></i> Connect with WhatsApp</a>
        </div>
    </div>
    <script>
        const confettiWrapper = document.getElementById('confetti-wrapper');
        setInterval(function () {
            const el = document.createElement('div');
            el.className = 'confetti-piece';
            const size = Math.random() * 8 + 4;
            el.style.width = size + 'px';
            el.style.height = size + 'px';
            el.style.left = Math.random() * 100 + 'vw';
            el.style.backgroundColor = 'hsl(' + Math.random() * 360 + ', 70%, 60%)';
            el.style.animationDuration = (Math.random() * 3 + 3) + 's';
            confettiWrapper.appendChild(el);
            setTimeout(function () { el.remove(); }, 6000);
        }, 150);
    </script>
</body>
</html>
