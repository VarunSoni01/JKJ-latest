<?php
$page_title = 'Editions';
$this->load->view('user/header', ['page_title' => $page_title]);
?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
<link rel="stylesheet" href="<?php echo base_url('assets/css/user-listing.css'); ?>" />
<style>
    .wrap {
        /* max-width: 1100px; */
        margin: 0 auto 48px;
        padding: 28px;
        overflow: hidden;
        width: 100%;
        box-sizing: border-box;
        padding-top: 0px !important;
    }

    #campaignsContainer {
        margin-bottom: 40px;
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
        border-top: 6px solid #0077b6;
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

    /* Info Section */
    .info-section {
        background: linear-gradient(135deg, #fff9e6 0%, #ffe6cc 100%);
        padding: 35px 30px;
        border-radius: var(--radius);
        margin-bottom: 25px;
        border: 2px solid var(--accent-gold);
        box-shadow: 0 12px 40px rgba(255, 191, 59, 0.15);
    }

    .info-section h3 {
        color: var(--text);
        font-size: 26px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 800;
        background: linear-gradient(90deg, var(--accent-gold), var(--accent-deep));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .info-section p {
        color: var(--text);
        font-size: 16px;
        line-height: 1.9;
        text-align: center;
        margin: 0;
    }

    .info-highlight {
        background: white;
        padding: 15px 20px;
        border-radius: 10px;
        margin: 15px 0;
        border-left: 4px solid var(--accent-gold);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
        margin: 20px 0;
    }

    .feature-item {
        background: white;
        padding: 12px;
        border-radius: 8px;
        text-align: center;
        font-weight: 600;
        color: var(--text);
        font-size: 14px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    /* Responsive */
    @media (max-width: 576px) {
        .wrap {
            padding: 20px;
        }
    }
</style>

<div class="wrap">

    <!-- Newspaper Editions Listing -->
    <section id="campaignsContainer">
        <!-- Loader shown initially -->
        <div class="loader-container">
            <div class="spinner"></div>
            <p>Loading campaigns...</p>
        </div>
    </section>
</div>

<script>
    const baseUrl = "<?php echo base_url(); ?>";
</script>

<!-- Import Backend Script -->
<script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>
<script src="<?php echo base_url('assets/js/campaign-list-backend.js'); ?>"></script>

<?php $this->load->view('user/footer'); ?>

</html>