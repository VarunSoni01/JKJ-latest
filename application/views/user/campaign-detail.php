<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Image Gallery</title>

    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-storage-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>

    <link rel="icon" type="image/png" href="<?php echo base_url('assets/images/jkj-logo.png'); ?>" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/util.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/main.css'); ?>">

    <link rel="stylesheet" href="<?php echo base_url('assets/css/user-header.css'); ?>" />

    <style>
        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        @keyframes spin {
            0% {
                transform: translate(-50%, -50%) rotate(0deg);
            }

            100% {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }

        .hidden {
            display: none;
        }

        img {
            display: block;
            max-width: 100%;
            margin: 10px auto;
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
    <div class="spinner" id="spinner"></div>
    <div class="gallery"></div>
</body>

<script>
    const baseUrl = '<?php echo base_url(); ?>';
</script>

<script src=" <?php echo base_url('assets/js/common-js.js'); ?>"></script>

<script>
    // Firebase configuration and initialization
    const firebaseConfig = {
        apiKey: "AIzaSyCqbFW9VUAXKhrLdtqSXhpYFzInCASkrXA",
        authDomain: "onon-4b94c.firebaseapp.com",
        databaseURL: "https://onon-4b94c-default-rtdb.firebaseio.com",
        projectId: "onon-4b94c",
        storageBucket: "onon-4b94c.appspot.com",
        messagingSenderId: "737439084552",
        appId: "1:737439084552:web:3d94bedc3d8526b58d61bd",
        measurementId: "G-QD3GM558ZM",
    };


    // Initialize Firebase
    firebase.initializeApp(firebaseConfig);
    const firestore = firebase.firestore();

    // Fetch campaign images sorted by position
    async function fetchCampaigns() {
        const spinner = document.getElementById("spinner");

        const campaignUid = decodeURIComponent("<?php echo ($campaignName); ?>");
        console.log("Campaign UID:", campaignUid);

        try {
            // Fetch campaign images from API
            const response = await fetch(baseUrl + 'api/get-campaign-images/' + encodeURIComponent(campaignUid), {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to fetch campaign images');
            }

            const result = await response.json();

            if (result.status === 'error') {
                console.error('Error fetching campaign images:', result.message);
                return;
            }

            const images = result.images;
            console.log("Images:", images);

            // Display images
            images.forEach((imageData) => {
                const img = document.createElement("img");
                img.src = "<?php echo base_url('assets/images/image-loading-placeholder.png'); ?>"; // Placeholder
                img.alt = "Campaign Image";
                img.style.width = "100%";
                img.style.pointerEvents = "none";
                img.style.userSelect = "none";
                document.body.appendChild(img);

                // Load actual image
                const actualImage = new Image();
                actualImage.onload = () => {
                    img.src = actualImage.src; // Replace with actual image
                };
                actualImage.src = baseUrl + imageData.image_path;
            });
        } catch (error) {
            console.error("Error fetching campaigns:", error);
        } finally {
            // Hide spinner after fetching is complete
            spinner.classList.add("hidden");
        }
    }

    // Check if user is already verified within the last 2 hours
    // const checkVerificationStatus = () => {
    //     const isVerified = localStorage.getItem('isVerified');
    //     const verificationTime = localStorage.getItem('verificationTime');
    //     const currentTime = new Date().getTime();
    //     const sevenDays = 28 * 24 * 60 * 60 * 1000; // 28 days in milliseconds

    //     if (isVerified && verificationTime && (currentTime - verificationTime < sevenDays)) {} else {
    //         window.location.href = "";
    //     }
    // };

    async function checkLogin() {
        const verificationStatus = await checkVerificationStatus();
        if (!verificationStatus) {
            window.location.href = '<?php echo base_url(); ?>';
        }
    }



    // Call the checkVerificationStatus function on page load
    window.onload = checkLogin();


    // Call the function to fetch campaigns
    fetchCampaigns();
</script>

</html>