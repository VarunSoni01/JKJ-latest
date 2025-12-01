<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging out...</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(180deg, #fffaf5 0%, #fff8ee 100%);
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        .logout-container {
            text-align: center;
            padding: 40px;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 191, 59, 0.2);
            border-top: 4px solid #ff8a00;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .logout-text {
            color: #0b1420;
            font-size: 18px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="logout-container">
        <div class="spinner"></div>
        <div class="logout-text">Logging out...</div>
    </div>

    <script>
        // Clear all localStorage data
        localStorage.removeItem('isVerified');
        localStorage.removeItem('userToken');
        localStorage.removeItem('userNumber');
        localStorage.removeItem('expiryTime');
        localStorage.removeItem('verificationTime');

        // Clear all localStorage (optional - use this if you want to clear everything)
        // localStorage.clear();

        console.log('User logged out, localStorage cleared');

        // Redirect to home page after a brief delay
        setTimeout(() => {
            window.location.href = '<?php echo base_url(); ?>';
        }, 500);
    </script>
</body>

</html>