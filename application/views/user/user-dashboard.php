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
            <p style="font-size: 17px;">पहले से ग्राहक हैं?<br>OTP से लॉगिन करें</p>
            <p style="font-size: 15px; color: var(--muted); margin-top: -10px;">Already a subscriber? Login with OTP</p>
            <button onclick="openOTPModal()" class="user-card-btn secondary" style="font-size: 20px; padding: 18px 36px; border: none;">
                🔐 OTP से लॉगिन करें
            </button>

            <div class="divider-small" style="margin: 20px 0;">
                <span style="font-size: 14px;">या | OR</span>
            </div>

            <p style="font-size: 15px; margin-bottom: 10px;">मोबाइल बदल गया है?<br><small style="color: var(--muted);">Changed phone?</small></p>
            <a href="tel:+919179185316" class="user-card-btn secondary" style="font-size: 18px; padding: 14px 28px; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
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

<!-- OTP Login Modal -->
<div id="otpModal" class="otp-modal" style="display: none;">
    <div class="otp-modal-content">
        <span class="otp-close" onclick="closeOTPModal()">&times;</span>
        <h2 style="text-align: center; color: var(--text); margin-bottom: 10px;">🔐 OTP से लॉगिन करें</h2>
        <p style="text-align: center; color: var(--muted); margin-bottom: 25px;">Login with OTP</p>

        <div id="mobileNumberSection">
            <div class="otp-input-group">
                <label for="otpMobile" style="display: block; margin-bottom: 8px; color: var(--text); font-weight: 600;">मोबाइल नंबर | Mobile Number</label>
                <input type="tel" id="otpMobile" class="otp-input" placeholder="10 अंकों का मोबाइल नंबर" maxlength="10" pattern="[0-9]{10}" inputmode="numeric" required>
                <small style="color: var(--muted); display: block; margin-top: 5px;">कृपया अपना पंजीकृत मोबाइल नंबर दर्ज करें</small>
            </div>
            <button onclick="sendOTPToOldSubscriber()" class="otp-btn" id="sendOtpBtn">
                📨 OTP भेजें | Send OTP
            </button>
        </div>

        <div id="otpVerificationSection" style="display: none;">
            <div class="otp-input-group">
                <label for="otpCode" style="display: block; margin-bottom: 8px; color: var(--text); font-weight: 600;">OTP दर्ज करें | Enter OTP</label>
                <input type="text" id="otpCode" class="otp-input" placeholder="6 अंकों का OTP" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required>
                <small style="color: var(--muted); display: block; margin-top: 5px;">आपके मोबाइल पर भेजा गया 6 अंकों का OTP दर्ज करें</small>
            </div>
            <button onclick="verifyOTPForOldSubscriber()" class="otp-btn" id="verifyOtpBtn">
                ✅ OTP सत्यापित करें | Verify OTP
            </button>
            <button onclick="resendOTPToOldSubscriber()" class="otp-btn-secondary" style="margin-top: 10px;">
                🔄 OTP फिर से भेजें | Resend OTP
            </button>
        </div>

        <div id="otpSpinner" class="otp-spinner" style="display: none;">
            <div class="spinner"></div>
            <p style="margin-top: 15px; color: var(--muted);">कृपया प्रतीक्षा करें...</p>
        </div>
    </div>
</div>

<style>
    .otp-modal {
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(5px);
        animation: fadeIn 0.3s ease;
    }

    .otp-modal-content {
        background: white;
        margin: 5% auto;
        padding: 35px;
        border-radius: 16px;
        max-width: 450px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: slideIn 0.3s ease;
        position: relative;
    }

    .otp-close {
        color: var(--muted);
        float: right;
        font-size: 32px;
        font-weight: bold;
        cursor: pointer;
        line-height: 1;
        transition: color 0.2s ease;
    }

    .otp-close:hover {
        color: #ef4444;
    }

    .otp-input-group {
        margin-bottom: 20px;
    }

    .otp-input {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 16px;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .otp-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .otp-btn {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .otp-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
    }

    .otp-btn:active {
        transform: translateY(0);
    }

    .otp-btn-secondary {
        width: 100%;
        padding: 12px;
        background: transparent;
        color: #667eea;
        border: 2px solid #667eea;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .otp-btn-secondary:hover {
        background: rgba(102, 126, 234, 0.1);
    }

    .otp-spinner {
        text-align: center;
        padding: 20px;
    }

    .spinner {
        border: 4px solid #f3f4f6;
        border-top: 4px solid #667eea;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 0 auto;
    }

    .divider-small {
        text-align: center;
        margin: 15px 0;
        position: relative;
    }

    .divider-small::before {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        height: 1px;
        background: rgba(18, 24, 32, 0.1);
    }

    .divider-small span {
        background: white;
        padding: 0 15px;
        position: relative;
        color: var(--muted);
        font-weight: 600;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes slideIn {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @media (max-width: 768px) {
        .otp-modal-content {
            margin: 20% auto;
            padding: 25px 20px;
            width: 92%;
        }
    }
</style>

<?php $this->load->view('user/footer'); ?>

<script>
    // OTP Modal Functions
    function openOTPModal() {
        document.getElementById('otpModal').style.display = 'block';
        document.getElementById('mobileNumberSection').style.display = 'block';
        document.getElementById('otpVerificationSection').style.display = 'none';
        document.getElementById('otpSpinner').style.display = 'none';
        document.getElementById('otpMobile').value = '';
        document.getElementById('otpCode').value = '';
    }

    function closeOTPModal() {
        document.getElementById('otpModal').style.display = 'none';
    }

    // Restrict input to numbers only
    document.addEventListener('DOMContentLoaded', function() {
        const otpMobile = document.getElementById('otpMobile');
        const otpCode = document.getElementById('otpCode');

        // Only allow numbers for mobile number
        otpMobile.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Only allow numbers for OTP code
        otpCode.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Prevent non-numeric keypress
        [otpMobile, otpCode].forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key && !/[0-9]/.test(e.key)) {
                    e.preventDefault();
                }
            });
        });
    });

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('otpModal');
        if (event.target == modal) {
            closeOTPModal();
        }
    }

    // Send OTP to old subscriber
    async function sendOTPToOldSubscriber() {
        const mobileNumber = document.getElementById('otpMobile').value.trim();

        // Validate mobile number
        if (!/^\d{10}$/.test(mobileNumber)) {
            alert('कृपया वैध 10 अंकों का मोबाइल नंबर दर्ज करें\nPlease enter a valid 10-digit mobile number');
            return;
        }

        // Show spinner
        document.getElementById('mobileNumberSection').style.display = 'none';
        document.getElementById('otpSpinner').style.display = 'block';

        try {
            // Call the new API endpoint to validate user and send OTP
            const response = await fetch('<?php echo site_url('api/send-otp'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    mobile_number: mobileNumber
                })
            });

            const data = await response.json();

            if (data.status === 'success') {
                // Hide spinner and show OTP verification section
                document.getElementById('otpSpinner').style.display = 'none';
                document.getElementById('otpVerificationSection').style.display = 'block';

                alert('OTP आपके मोबाइल नंबर पर भेजा गया है\nOTP sent to your mobile number');
            } else {
                // Validation failed - show appropriate error message
                document.getElementById('otpSpinner').style.display = 'none';
                document.getElementById('mobileNumberSection').style.display = 'block';

                // Display error message based on error code
                if (data.code === 'USER_NOT_FOUND') {
                    alert('उपयोगकर्ता उपलब्ध नहीं है। कृपया रिचार्ज करें।\nUser not available. Please recharge.');
                } else if (data.code === 'USER_INACTIVE') {
                    alert('उपयोगकर्ता निष्क्रिय है। कृपया अपना खाता रिचार्ज करें।\nUser is inactive. Please recharge your account.');
                } else if (data.code === 'PLAN_NOT_FOUND') {
                    alert('योजना नहीं मिली। कृपया अपना खाता रिचार्ज करें।\nPlan not found. Please recharge your account.');
                } else if (data.code === 'PLAN_EXPIRED') {
                    alert('आपकी योजना समाप्त हो गई है। कृपया अपना खाता रिचार्ज करें।\nYour plan has expired. Please recharge your account.');
                } else {
                    alert(data.message || 'कुछ गलत हो गया। कृपया पुनः प्रयास करें\nSomething went wrong. Please try again');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            document.getElementById('otpSpinner').style.display = 'none';
            document.getElementById('mobileNumberSection').style.display = 'block';
            alert('कुछ गलत हो गया। कृपया पुनः प्रयास करें\nSomething went wrong. Please try again');
        }
    }

    // Verify OTP for old subscriber
    async function verifyOTPForOldSubscriber() {
        const mobileNumber = document.getElementById('otpMobile').value.trim();
        const otp = document.getElementById('otpCode').value.trim();

        // Validate OTP
        if (!/^\d{6}$/.test(otp)) {
            alert('कृपया वैध 6 अंकों का OTP दर्ज करें\nPlease enter a valid 6-digit OTP');
            return;
        }

        // Show spinner
        document.getElementById('otpVerificationSection').style.display = 'none';
        document.getElementById('otpSpinner').style.display = 'block';

        try {
            // Verify OTP with backend
            const response = await fetch('<?php echo site_url('api/verify-otp'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    mobile_number: mobileNumber,
                    otp: otp
                })
            });

            const data = await response.json();

            if (data.status === 'success') {
                // Store verification data in localStorage
                localStorage.setItem('userNumber', data.data.userNumber);
                localStorage.setItem('userToken', data.data.userToken);
                localStorage.setItem('isVerified', data.data.isVerified);
                localStorage.setItem('verificationTime', data.data.verificationTime);
                localStorage.setItem('expiryTime', data.data.expiryTime);

                alert('सफलतापूर्वक लॉगिन हो गया!\nSuccessfully logged in!');

                // Redirect to campaigns page
                window.location.href = '<?php echo site_url('campaigns'); ?>';
            } else {
                // Invalid OTP or error
                document.getElementById('otpSpinner').style.display = 'none';
                document.getElementById('otpVerificationSection').style.display = 'block';
                alert(data.message || 'गलत OTP। कृपया पुनः प्रयास करें\nInvalid OTP. Please try again');
            }
        } catch (error) {
            console.error('Error:', error);
            document.getElementById('otpSpinner').style.display = 'none';
            document.getElementById('otpVerificationSection').style.display = 'block';
            alert('सत्यापन में त्रुटि। कृपया पुनः प्रयास करें\nVerification error. Please try again');
        }
    }

    // Resend OTP
    async function resendOTPToOldSubscriber() {
        const mobileNumber = document.getElementById('otpMobile').value.trim();

        document.getElementById('otpVerificationSection').style.display = 'none';
        document.getElementById('otpSpinner').style.display = 'block';

        try {
            // Call backend API to validate and resend
            const response = await fetch('<?php echo site_url('api/resend-otp'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    mobile_number: mobileNumber
                })
            });

            const data = await response.json();

            if (data.status === 'success') {
                document.getElementById('otpSpinner').style.display = 'none';
                document.getElementById('otpVerificationSection').style.display = 'block';
                alert('OTP फिर से भेजा गया\nOTP resent successfully');
            } else {
                document.getElementById('otpSpinner').style.display = 'none';
                document.getElementById('otpVerificationSection').style.display = 'block';
                alert(data.message || 'OTP भेजने में त्रुटि\nError sending OTP');
            }
        } catch (error) {
            console.error('Error:', error);
            document.getElementById('otpSpinner').style.display = 'none';
            document.getElementById('otpVerificationSection').style.display = 'block';
            alert('OTP भेजने में त्रुटि\nError sending OTP');
        }
    }


    // Check verification status on page load
    (async function() {
        const checkData = await checkVerificationStatus();
        if (checkData) {
            window.location.href = '<?php echo site_url('campaigns'); ?>';
        }
    })();
</script>

</html>