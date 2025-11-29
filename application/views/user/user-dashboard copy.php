<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jeevan Ka Jal - Welcome</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/images/jkj-logo.png'); ?>" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
            overflow: hidden;
        }
        
        .brand-sub{
            display: none;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 20s infinite ease-in-out;
        }

        .circle:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .circle:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 70%;
            left: 80%;
            animation-delay: 2s;
        }

        .circle:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 40%;
            left: 85%;
            animation-delay: 4s;
        }

        .circle:nth-child(4) {
            width: 100px;
            height: 100px;
            top: 80%;
            left: 15%;
            animation-delay: 1s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-30px) rotate(180deg);
            }
        }

        /* Main Container */
        .landing-container {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .content-wrapper {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 900px;
            width: 100%;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header Section */
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 40px;
            text-align: center;
            position: relative;
        }

        .logo-container {
            margin-bottom: 20px;
        }

        .logo-img {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            padding: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .header-section h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .header-section p {
            font-size: 18px;
            opacity: 0.95;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Content Section */
        .content-section {
            padding: 50px 40px;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 40px;
        }

        .welcome-text h2 {
            color: #333;
            font-size: 28px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .welcome-text p {
            color: #666;
            font-size: 16px;
            line-height: 1.8;
            max-width: 700px;
            margin: 0 auto;
        }

        /* How It Works Section */
        .how-it-works {
            margin: 40px 0;
        }

        .how-it-works h3 {
            color: #333;
            font-size: 24px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 600;
        }

        .steps-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .step-card {
            background: #f8f9fa;
            padding: 30px 25px;
            border-radius: 16px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 2px solid transparent;
        }

        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin: 0 auto 20px;
        }

        .step-card h4 {
            color: #333;
            font-size: 18px;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .step-card p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Support Section */
        .support-section {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            padding: 40px;
            border-radius: 16px;
            margin: 40px 0;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .support-section h3 {
            color: #d84315;
            font-size: 26px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .support-section p {
            color: #6d4c41;
            font-size: 16px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .contact-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .phone-number {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin: 20px 0;
        }

        .phone-icon {
            width: 50px;
            height: 50px;
            background: #28a745;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: ring 2s infinite;
        }

        @keyframes ring {

            0%,
            100% {
                transform: rotate(0deg);
            }

            10%,
            30% {
                transform: rotate(-10deg);
            }

            20%,
            40% {
                transform: rotate(10deg);
            }
        }

        .phone-icon i {
            color: white;
            font-size: 24px;
        }

        .phone-number a {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .phone-number a:hover {
            color: #764ba2;
        }

        .support-hours {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }

        .support-hours i {
            color: #667eea;
            margin-right: 8px;
        }

        /* Call to Action */
        .cta-section {
            text-align: center;
            margin-top: 40px;
            padding: 30px;
            background: linear-gradient(135deg, #e0f7fa 0%, #b2ebf2 100%);
            border-radius: 16px;
        }

        .cta-section h3 {
            color: #00695c;
            font-size: 22px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .btn-call-support {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-call-support:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-call-support i {
            margin-right: 10px;
            animation: ring 2s infinite;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 30px 40px;
            background: #f8f9fa;
            color: #666;
            font-size: 14px;
        }

        .footer p {
            margin: 5px 0;
        }

        /* Info Cards */
        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .info-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .info-card i {
            font-size: 36px;
            color: #667eea;
            margin-bottom: 15px;
        }

        .info-card h4 {
            color: #333;
            font-size: 16px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .info-card p {
            color: #666;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-section {
                padding: 40px 25px;
            }

            .header-section h1 {
                font-size: 28px;
            }

            .content-section {
                padding: 40px 25px;
            }

            .welcome-text h2 {
                font-size: 24px;
            }

            .steps-container {
                grid-template-columns: 1fr;
            }

            .support-section {
                padding: 30px 20px;
            }

            .phone-number a {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <!-- Main Container -->
    <div class="landing-container">
        <div class="content-wrapper">
            <!-- Header Section -->
            <div class="header-section">
                <div class="logo-container">
                    <img src="<?php echo base_url('assets/images/jkj-logo.png'); ?>" alt="Jeevan Ka Jal Logo" class="logo-img" />
                </div>
                <h1>Jeevan Ka Jal</h1>
                <p>Family-focused motivational media featuring wellness, education, health, and personality development</p>
            </div>

            <!-- Content Section -->
            <div class="content-section">
                <div class="welcome-text">
                    <h2>Welcome to Our Access Portal</h2>
                    <p>
                        We use a secure token-based access system to ensure the safety and privacy of our users.
                        To access our campaigns and content, you'll need a unique access link provided by our admin team.
                    </p>
                </div>

                <!-- Info Cards -->
                <div class="info-cards">
                    <div class="info-card">
                        <i class="bi bi-shield-check"></i>
                        <h4>Secure Access</h4>
                        <p>Token-based authentication for your safety</p>
                    </div>
                    <div class="info-card">
                        <i class="bi bi-link-45deg"></i>
                        <h4>One-Time Link</h4>
                        <p>Each link is unique and single-use</p>
                    </div>
                    <div class="info-card">
                        <i class="bi bi-clock-history"></i>
                        <h4>24-Hour Validity</h4>
                        <p>Links expire after 24 hours</p>
                    </div>
                </div>

                <!-- How It Works -->
                <div class="how-it-works">
                    <h3>How to Get Access</h3>
                    <div class="steps-container">
                        <div class="step-card">
                            <div class="step-number">1</div>
                            <h4>Contact Admin</h4>
                            <p>Call our support number to request access to campaigns</p>
                        </div>
                        <div class="step-card">
                            <div class="step-number">2</div>
                            <h4>Receive Link</h4>
                            <p>Admin will generate and send you a unique access link</p>
                        </div>
                        <div class="step-card">
                            <div class="step-number">3</div>
                            <h4>Access Content</h4>
                            <p>Click the link to authenticate and view available campaigns</p>
                        </div>
                    </div>
                </div>

                <!-- Support Section -->
                <div class="support-section">
                    <h3><i class="bi bi-headset"></i> Need Access? Contact Our Support Team</h3>
                    <p>
                        Our dedicated support team is ready to help you get started.
                        Call us to receive your personalized access link.
                    </p>

                    <div class="contact-box">
                        <div class="phone-number">
                            <div class="phone-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <a href="tel:+919179185316">+919179 185316</a>
                        </div>

                        <div class="support-hours">
                            <i class="bi bi-clock"></i>
                            <strong>Available:</strong> Monday - Saturday, 9:00 AM - 6:00 PM
                        </div>
                    </div>
                </div>

                <!-- Call to Action -->
                <div class="cta-section">
                    <h3>Ready to Get Started?</h3>
                    <a href="tel:+919179185316" class="btn-call-support">
                        <i class="bi bi-telephone-fill"></i>
                        Call Now for Access Link
                    </a>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p><strong>&copy; 2025 Jeevan Ka Jal</strong> | All Rights Reserved</p>
                <p>Family-focused motivational media | Nayara - Social Initiatives</p>
            </div>
        </div>
    </div>
</body>

</html>