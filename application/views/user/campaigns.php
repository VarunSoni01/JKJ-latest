<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jeevan Ka Jal - Editions</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/images/jkj-logo.png'); ?>" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />

    <link rel="stylesheet" href="<?php echo base_url('assets/css/user-header.css'); ?>" />
    <link rel="stylesheet" href="<?php echo base_url('assets/css/user-listing.css'); ?>" />
    <link rel="stylesheet" href="<?php echo base_url('assets/css/user-footer.css'); ?>" />
    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            background-color: #f9f9f9;
            color: #333;
            min-height: 100vh;
            /* ✅ makes full viewport height */
            display: flex;
            flex-direction: column;
        }

        /* Loader styles */
        .loader-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 300px;
            text-align: center;
            color: #0077b6;
            font-family: 'Poppins', sans-serif;
        }

        .spinner {
            border: 6px solid #f3f3f3;
            /* Light grey */
            border-top: 6px solid #0077b6;
            /* Primary color */
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin-bottom: 10px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar">
            <div class="logo d-flex align-items-center">
                <img src="<?php echo base_url('assets/images/jkj-logo.png'); ?>" alt="Jeevan Ka Jal Logo" class="logo-img" />
                <a href="#">Jeevan Ka Jal</a>
            </div>
        </nav>
    </header>



    <div class="main-content">

        <!-- Newspaper Editions Listing -->
        <section id="campaignsContainer">
            <!-- Loader shown initially -->
            <div class="loader-container">
                <div class="spinner"></div>
                <p>Loading campaigns...</p>
            </div>
        </section>

    </div>

    <!-- Footer -->
    <footer>
        <h1>Jeevan Ka Jal</h1>
        <p><strong>Family focused motivational media</strong></p>

        <p style="margin-top: 10px;"><strong>Featuring</strong></p>
        <p>Wellness, Education, Health, Employability, Personality Development, Income Generation, Communication and more</p>

        <p style="margin-top: 10px;"><strong>Print and ePaper</strong></p>

        <p style="margin-top: 10px;"><strong>Nayara</strong> - Social initiatives</p>

        <p style="margin-top: 10px; font-size: 13px;">RNI NO: MPBIL-2009-30100</p>

        <p style="margin-top: 10px; color: #4ade80; font-weight: 600;">✓ No negative News</p>

        <hr style="border-color: #444; margin: 15px auto; width: 80%;" />

        <p>&copy; 2025 Jeevan Ka Jal | All Rights Reserved</p>
        <p>
            <!-- <a href="#">About</a> | <a href="#">Privacy Policy</a> | <a href="#">Contact</a> -->
        </p>
    </footer>

    <script>
        const baseUrl = "<?php echo base_url(); ?>";
    </script>

    <!-- Import Backend Script -->
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>
    <script src=" <?php echo base_url('assets/js/common-js.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/campaign-list-backend.js'); ?>"></script>
</body>

</html>