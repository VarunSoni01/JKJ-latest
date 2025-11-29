<?php
$page_title = 'Dashboard';
$this->load->view('user/header', ['page_title' => $page_title]);
?>

<!-- User Type Selection -->
<div class="user-type-section">
    <h2>🙏 स्वागत है | Welcome</h2>
    <p style="text-align: center; color: var(--muted); margin-bottom: 30px; font-size: 17px;">कृपया अपनी स्थिति चुनें | Please choose your option</p>

    <div class="user-type-grid">
        <!-- New User Card -->
        <div class="user-card">
            <div class="user-card-icon new">
                ⭐
            </div>
            <h3>नए ग्राहक<br><small style="font-size: 16px; font-weight: 500;">New User</small></h3>
            <p style="font-size: 17px;">पहली बार उपयोग कर रहे हैं?<br>प्लान देखें और खरीदें</p>
            <p style="font-size: 15px; color: var(--muted); margin-top: -10px;">First time? View & buy plans</p>
            <a href="<?php echo site_url('plans'); ?>" class="user-card-btn" style="font-size: 20px; padding: 18px 36px;">
                📋 प्लान देखें
            </a>
        </div>

        <!-- Existing Subscriber Card -->
        <div class="user-card">
            <div class="user-card-icon existing">
                📱
            </div>
            <h3>पुराने ग्राहक<br><small style="font-size: 16px; font-weight: 500;">Old Subscriber</small></h3>
            <p style="font-size: 17px;">मोबाइल बदल गया है?<br>नया मोबाइल पर चालू करने के लिए कॉल करें</p>
            <p style="font-size: 15px; color: var(--muted); margin-top: -10px;">Changed phone? Call to activate</p>
            <a href="tel:+919179185316" class="user-card-btn secondary" style="font-size: 20px; padding: 18px 36px;">
                📞 कॉल करें
            </a>
        </div>
    </div>
</div>

<div class="divider">
    <span>या | OR</span>
</div>

<!-- Support Section -->
<div class="call-box">
    <h2>📞 मदद चाहिए? Need Help?</h2>
    <p style="font-size: 17px;">किसी भी सहायता के लिए कॉल करें<br>Call for any assistance</p>
    <a href="tel:+919179185316" class="phone-button" style="font-size: 24px; padding: 18px 40px;">
        <span class="phone-icon">📱</span>
        +91 91791 85316
    </a>
    <div class="support-hours" style="font-size: 16px;">
        ⏰ सोमवार - शनिवार | Mon - Sat<br>सुबह 9 बजे से शाम 6 बजे तक | 9 AM - 6 PM
    </div>
</div>

<?php $this->load->view('user/footer'); ?>

<script>
    (async function() {
        const checkData = await checkVerificationStatus();
        console.log()
        if (checkData) {
            window.location.href = '<?php echo site_url('campaigns'); ?>';
        }
    })();
</script>

</html>