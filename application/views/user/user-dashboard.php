<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jeevan Ka Jal - Welcome</title>
    <link rel="icon" type="image/png" href="assets/images/jkj-logo.png" />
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
            background: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('assets/images/bg-image.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.5;
            z-index: 0;
            pointer-events: none;
        }

        .container {
            background: white;
            position: relative;
            z-index: 1;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            padding: 0;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #6675df 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .logo {
            width: 90px;
            height: 90px;
            background: white;
            border-radius: 50%;
            padding: 10px;
            margin: 0 auto 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header p {
            font-size: 16px;
            opacity: 0.95;
        }

        /* Content */
        .content {
            padding: 40px 30px;
        }

        /* Call Support Box - MOST IMPORTANT */
        .call-box {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            padding: 35px 30px;
            border-radius: 16px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }

        .call-box h2 {
            color: white;
            font-size: 24px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .call-box p {
            color: rgba(255, 255, 255, 0.95);
            font-size: 16px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .phone-button {
            background: white;
            color: #28a745;
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 22px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s, box-shadow 0.3s;
            letter-spacing: 1px;
        }

        .phone-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
            text-decoration: none;
            color: #28a745;
        }

        .phone-icon {
            display: inline-block;
            animation: ring 2s infinite;
            margin-right: 10px;
        }

        @keyframes ring {

            0%,
            100% {
                transform: rotate(0deg);
            }

            10%,
            30% {
                transform: rotate(-15deg);
            }

            20%,
            40% {
                transform: rotate(15deg);
            }
        }

        .support-hours {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin-top: 20px;
        }

        /* Simple Info Section */
        .info-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .info-section h3 {
            color: #333;
            font-size: 20px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 600;
        }

        .info-section p {
            color: #666;
            font-size: 15px;
            line-height: 1.8;
            text-align: center;
            margin: 0;
        }

        /* Simple Steps */
        .steps {
            margin-top: 30px;
        }

        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
        }

        .step-number {
            background: linear-gradient(135deg, #667eea 0%, #6675df 100%);
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            flex-shrink: 0;
            margin-right: 15px;
        }

        .step-text {
            flex: 1;
        }

        .step-text strong {
            color: #333;
            font-size: 16px;
            display: block;
            margin-bottom: 5px;
        }

        .step-text p {
            color: #666;
            font-size: 14px;
            margin: 0;
            line-height: 1.5;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 25px;
            background: #f8f9fa;
            color: #666;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .header {
                padding: 30px 20px;
            }

            .header h1 {
                font-size: 26px;
            }

            .content {
                padding: 30px 20px;
            }

            .call-box h2 {
                font-size: 20px;
            }

            .phone-button {
                font-size: 16px;
                padding: 14px 25px;
                letter-spacing: 0.5px;
                white-space: nowrap;
            }

            .phone-icon {
                margin-right: 6px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <img src="assets/images/jkj-logo.png" alt="Logo" class="logo" />
            <h1>Jeevan Ka Jal</h1>
            <p>Welcome to our platform</p>
        </div>

        <!-- Content -->
        <div class="content">

            <!-- MAIN ACTION - Call Support Box -->
            <div class="call-box">
                <h2>📞 Need Access?</h2>
                <p>Call us to get your access link</p>
                <a href="tel:+919179185316" class="phone-button">
                    <span class="phone-icon">📱</span>
                    +919179 185316
                </a>
                <div class="support-hours">
                    ⏰ Mon - Sat, 9:00 AM - 6:00 PM
                </div>
            </div>

            <!-- About Jeevan Ka Jal -->
            <div class="info-section">
                <h3>About Jeevan Ka Jal</h3>
                <p>
                    <strong>Family focused motivational media</strong>
                </p>
                <p style="margin-top: 15px; line-height: 1.8;">
                    <strong>Featuring:</strong><br>
                    Wellness, Education, Health, Employability, Personality Development,
                    Income Generation, Communication and more.
                </p>
                <p style="margin-top: 15px;">
                    <strong>Print and ePaper</strong>
                </p>
                <p style="margin-top: 10px;">
                    <strong>Nayara</strong> - Social initiatives
                </p>
                <p style="margin-top: 10px; font-size: 13px; color: #666;">
                    RNI NO: MPBIL-2009-30100
                </p>
                <p style="margin-top: 10px; color: #28a745; font-weight: 600;">
                    ✓ No negative News
                </p>
            </div>

            <!-- How to Access -->
            <div class="info-section" style="margin-top: 30px;">
                <h3>How to Access?</h3>
                <p>
                    This is a secure platform where you can view our campaigns.
                    To access, you need a special link from our team.
                </p>
            </div>

            <!-- Simple 3 Steps -->
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-text">
                        <strong>Call Us</strong>
                        <p>Contact our support number</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-text">
                        <strong>Get Your Link</strong>
                        <p>We'll send you a secure access link</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-text">
                        <strong>Click & Access</strong>
                        <p>Open the link to view campaigns</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>© 2025 Jeevan Ka Jal</strong></p>
            <p>Family-focused motivational media</p>
        </div>
    </div>
</body>

<script>
    // Check if user is already verified within the last 2 hours
    const checkVerificationStatus = () => {
        const isVerified = localStorage.getItem('isVerified');
        const verificationTime = localStorage.getItem('verificationTime');
        const currentTime = new Date().getTime();
        const sevenDays = 28 * 24 * 60 * 60 * 1000; // 28 days in milliseconds

        if (isVerified && verificationTime && (currentTime - verificationTime < sevenDays)) {
            // Redirect to image-content.html if verified within the last 2 hours
            window.location.href = '<?php echo base_url("/campaigns"); ?>';
            // console.log("Updated");
        } else {
            // console.log("Not Updated");
        }
    };

    // Call the checkVerificationStatus function on page load
    window.onload = checkVerificationStatus;
</script>

</html>