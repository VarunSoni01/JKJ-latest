<?php
$page_title = 'Edition Details';
$this->load->view('user/header', ['page_title' => $page_title]);
?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
    .spinner {
        border: 6px solid #f3f3f3;
        border-top: 6px solid #0077b6;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 20px auto;
        display: block;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .hidden {
        display: none;
    }

    .gallery {
        margin: 0 28px;
    }

    .gallery img {
        display: block;
        max-width: 100%;
        margin: 10px auto;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
    }

    /* @media (max-width: 576px) {
        .gallery {
            margin: 0 20px;
        }


    } */

    @media (max-width: 768px) {
        .gallery {
            margin: 0;
        }

        .container {
            padding-left: 0;
            padding-right: 0;
        }


    }
</style>

<div class="spinner" id="spinner"></div>
<div class="gallery" id="campaign-images"></div>
<script>
    const baseUrl = '<?php echo base_url(); ?>';
</script>

<script>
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
                document.getElementById('campaign-images').appendChild(img);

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

<?php $this->load->view('user/footer'); ?>

</html>