<?php
defined('BASEPATH') or exit('No direct script access allowed');
$page_title = (isset($success) && $success) ? 'Payment Successful' : 'Payment Failed';
$this->load->view('user/header', ['page_title' => $page_title]);
?>
<style>
    :root {
        --error: #ef4444;
    }

    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .payment-container {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .result-card {
        background: var(--card);
        border-radius: var(--radius);
        padding: 40px;
        border: 1px solid rgba(18, 24, 32, 0.04);
        box-shadow: var(--shadow);
        max-width: 520px;
        width: 100%;
        text-align: center;
        animation: slideUp 0.4s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .status-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: scaleIn 0.5s ease-out;
    }

    .status-icon.success {
        background: var(--success);
    }

    .status-icon.error {
        background: var(--error);
    }

    .status-icon svg {
        width: 48px;
        height: 48px;
        stroke: white;
        stroke-width: 3;
        fill: none;
    }

    @keyframes scaleIn {
        from {
            transform: scale(0);
        }

        to {
            transform: scale(1);
        }
    }

    h1 {
        color: var(--text);
        font-size: 28px;
        margin: 0 0 12px;
        font-weight: 800;
    }

    .message {
        color: var(--muted);
        font-size: 16px;
        line-height: 1.6;
        margin-bottom: 24px;
    }

    .details-box {
        background: #fbfaf7;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 28px;
        border: 1px solid rgba(18, 24, 32, 0.04);
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 12px 0;
        gap: 16px;
    }

    .detail-row strong {
        color: var(--text);
        font-weight: 700;
    }

    .detail-row span {
        color: var(--muted);
        font-family: Menlo, monospace;
        font-size: 14px;
        word-break: break-all;
        text-align: right;
    }

    .error-box {
        background: #fef2f2;
        border: 1px solid #fecaca;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 28px;
        color: #991b1b;
        font-size: 14px;
        line-height: 1.5;
    }

    .actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 12px;
    }

    .btn {
        background: linear-gradient(90deg, var(--accent-gold), var(--accent-deep));
        color: #291900;
        padding: 12px 24px;
        border-radius: 10px;
        border: 0;
        cursor: pointer;
        font-weight: 800;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 8px 20px rgba(255, 150, 50, 0.08);
        transition: transform .18s ease, box-shadow .18s ease;
        white-space: nowrap;
        text-align: center;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(255, 150, 50, 0.15);
    }

    .btn.secondary {
        background: transparent;
        color: var(--accent-orange);
        border: 1px solid rgba(255, 170, 80, 0.2);
        box-shadow: none;
    }

    .btn.secondary:hover {
        background: rgba(255, 170, 80, 0.05);
        box-shadow: 0 4px 12px rgba(255, 170, 80, 0.08);
    }

    .btn.whatsapp {
        background: #25D366;
        color: white;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn.whatsapp:hover {
        background: #20BA5A;
        color: white;
    }

    .btn.whatsapp svg {
        width: 20px;
        height: 20px;
        fill: white;
    }

    .redirect-message {
        margin-top: 16px;
        padding: 12px 16px;
        background: rgba(255, 191, 59, 0.1);
        border-radius: 8px;
        font-size: 14px;
        color: var(--text);
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .result-card {
            padding: 30px 20px;
        }

        .actions {
            flex-direction: column;
            width: 100%;
        }

        .btn {
            width: 100%;
            box-sizing: border-box;
        }
    }

    @media (max-width: 480px) {
        .result-card {
            padding: 30px 16px;
        }

        h1 {
            font-size: 24px;
        }

        .detail-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .detail-row span {
            text-align: left;
        }
    }
</style>

<div class="payment-container">
    <div class="result-card">
        <?php if (isset($success) && $success): ?>
            <!-- Success State -->
            <div class="status-icon success">
                <svg viewBox="0 0 24 24">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <h1>Payment Successful!</h1>
            <p class="message">
                Thank you for your payment! Your transaction has been completed successfully.
                <?php if (isset($planId)): ?>
                    <br><strong>Plan: <?php echo ucfirst(htmlspecialchars($planId)); ?></strong>
                <?php endif; ?>
            </p>
            <div class="details-box">
                <div class="detail-row">
                    <strong>Transaction ID:</strong>
                    <span><?php echo htmlspecialchars($merchantOrderId ?? 'N/A'); ?></span>
                </div>
                <?php if (isset($amount)): ?>
                    <div class="detail-row">
                        <strong>Amount Paid:</strong>
                        <span>₹<?php echo htmlspecialchars($amount); ?></span>
                    </div>
                <?php endif; ?>
                <?php if (isset($transactionId)): ?>
                    <div class="detail-row">
                        <strong>PhonePe Transaction ID:</strong>
                        <span><?php echo htmlspecialchars($transactionId); ?></span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="redirect-message" id="redirectMessage" style="display: none;">
                Redirecting to dashboard in <span id="countdown">3</span> seconds...
            </div>
            <div style="margin: 20px 0;">
                <label style="display: block; text-align: left; margin-bottom: 8px; font-weight: 600; color: var(--text); font-size: 14px;">Your Shareable Link:</label>
                <input type="text" value="<?php echo base_url(); ?>user-authorised?mobile=<?php echo isset($userNumber) ? htmlspecialchars($userNumber) : '9999999999'; ?>&token=abc123xyz456" readonly disabled style="width: 100%; padding: 12px; border: 1px solid rgba(18, 24, 32, 0.1); border-radius: 8px; background: #f9fafb; color: var(--muted); font-family: Menlo, monospace; font-size: 13px; box-sizing: border-box; filter: blur(1.5px); -webkit-user-select: none; user-select: none;" />
            </div>
            <div class="actions">
                <button onclick="shareOnWhatsApp()" class="btn whatsapp" id="whatsappBtn">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                    </svg>
                    Share on WhatsApp
                </button>
                <a href="<?php echo site_url('campaigns'); ?>" class="btn">Go to Dashboard</a>
                <a href="<?php echo site_url('plans'); ?>" class="btn secondary">View Plans</a>
            </div>
        <?php else: ?>
            <!-- Error State -->
            <div class="status-icon error">
                <svg viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </div>
            <h1>Payment Failed</h1>
            <p class="message">
                We're sorry, but your payment could not be processed. Please try again or contact support if the problem persists.
            </p>
            <?php if (isset($error)): ?>
                <div class="error-box">
                    <strong>Error Details:</strong><br>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($merchantOrderId)): ?>
                <div class="details-box">
                    <div class="detail-row">
                        <strong>Order ID:</strong>
                        <span><?php echo htmlspecialchars($merchantOrderId); ?></span>
                    </div>
                </div>
            <?php endif; ?>
            <div class="actions">
                <a href="<?php echo site_url('plans'); ?>" class="btn">Try Again</a>
                <a href="<?php echo site_url('campaigns'); ?>" class="btn secondary">Go to Dashboard</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-storage-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>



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

    <?php if (isset($success) && $success && isset($userNumber)): ?>
        // Set expiry time (assuming it's provided from the server)
        const expiryTime = <?php echo isset($expiryTime) ? json_encode($expiryTime) : 'null'; ?>;
        const userNumber = <?php echo json_encode($userNumber); ?>;
        const userToken = <?php echo json_encode($userToken); ?>;
        const isVerified = <?php echo isset($isVerified) ? json_encode($isVerified) : 'true'; ?>;
        const verificationTime = <?php echo isset($verificationTime) ? json_encode($verificationTime) : json_encode(date('Y-m-d H:i:s')); ?>;


        // Add this user in firebase also
        (async function() {
            const userDocRef = firestore.collection("users").doc(userNumber);

            try {
                const userDoc = await userDocRef.get();
                if (!userDoc.exists) {
                    console.log("Adding user to Firebase");
                    const user_id = Math.random().toString(36).substring(2, 15);
                    const registration_date = firebase.firestore.FieldValue.serverTimestamp();
                    const last_update = firebase.firestore.FieldValue.serverTimestamp();

                    // Add the user to Firestore
                    await userDocRef.set({
                        MobileNumber: userNumber,
                        user_id: user_id,
                        status: "active",
                        registration_date: registration_date,
                        last_update: last_update,
                        campaigns: [] // Add campaign directly while registering
                    });
                    console.log("User added successfully");
                } else {
                    console.log("User already exists in Firebase");
                }
            } catch (error) {
                console.error('Error adding user to Firebase:', error);
            }
        })();


        // Save to localStorage
        if (typeof(Storage) !== "undefined") {
            localStorage.setItem('userToken', userToken);
            localStorage.setItem('userNumber', userNumber);
            localStorage.setItem('isVerified', isVerified);
            localStorage.setItem('verificationTime', verificationTime);
            localStorage.setItem('expiryTime', expiryTime);
        } else {
            console.log("Local Storage not supported");
        }

        function generateUniqueToken() {
            // Generate a random token using crypto API or fallback
            const array = new Uint8Array(32);
            if (window.crypto && window.crypto.getRandomValues) {
                window.crypto.getRandomValues(array);
            } else {
                for (let i = 0; i < array.length; i++) {
                    array[i] = Math.floor(Math.random() * 256);
                }
            }
            return Array.from(array, byte => byte.toString(16).padStart(2, '0')).join('');
        }

        async function generateUserLink(mobileNumber) {
            try {
                document.getElementById("spinner-overlay").style.display = "flex";

                // Generate a unique token
                const token = generateUniqueToken();
                const expiresAt = firebase.firestore.Timestamp.fromDate(new Date(Date.now() + 24 * 60 * 60 * 1000)); // 24 hours expiry

                // Store token in Firestore
                await firestore.collection('auth-tokens').add({
                    token: token,
                    mobileNumber: mobileNumber,
                    used: false,
                    createdAt: firebase.firestore.FieldValue.serverTimestamp(),
                    expiresAt: expiresAt
                });

                // Generate the link with new format: base_url/user-authorised
                // const baseUrl = window.location.origin + window.location.pathname.replace('admin', '');
                const baseUrl = "<?php echo base_url(); ?>";
                const userLink = `${baseUrl}user-authorised?mobile=${mobileNumber}&token=${token}`;

            } catch (error) {
                console.error("Error generating link:", error);
            } finally {
                document.getElementById("spinner-overlay").style.display = "none";
            }
        }

        // Auto-redirect to dashboard after 3 seconds
        // let countdown = 3;
        // const countdownElement = document.getElementById('countdown');
        // const redirectInterval = setInterval(() => {
        //     countdown--;
        //     if (countdownElement) {
        //         countdownElement.textContent = countdown;
        //     }
        //     if (countdown <= 0) {
        //         clearInterval(redirectInterval);
        //         window.location.href = '<?php echo site_url('campaigns'); ?>';
        //     }
        // }, 1000);
        
        // WhatsApp Share Function
        window.shareOnWhatsApp = async function() {
            try {
                const mobileNumber = userNumber;

                if (!mobileNumber) {
                    alert('Mobile number not available');
                    return;
                }

                // Default dummy link for testing/fallback
                const defaultShareLink = "<?php echo base_url(); ?>user-authorised?mobile=" + mobileNumber + "&token=abc123xyz456def789ghi012jkl345mno678pqr901stu234vwx567yza890bcd123";

                let shareLink = defaultShareLink;

                try {
                    // Generate unique token for sharing
                    const token = generateUniqueToken();
                    const expiresAt = firebase.firestore.Timestamp.fromDate(new Date(Date.now() + 24 * 60 * 60 * 1000));

                    // Store token in Firestore
                    await firestore.collection('auth-tokens').add({
                        token: token,
                        mobileNumber: mobileNumber,
                        used: false,
                        createdAt: firebase.firestore.FieldValue.serverTimestamp(),
                        expiresAt: expiresAt
                    });

                    // Generate shareable link
                    const baseUrl = "<?php echo base_url(); ?>";
                    shareLink = `${baseUrl}user-authorised?mobile=${mobileNumber}&token=${token}`;
                } catch (fbError) {
                    console.warn('Firebase token generation failed, using default link:', fbError);
                }

                // Create WhatsApp message
                // const message = `🎉 Great news! I just subscribed to Jeevan Ka Jal!\n\n📰 Access all digital ePapers and exclusive content.\n\n✨ Join me and get started here:\n${shareLink}\n\n🌟 Jeevan Ka Jal`;
                
                const message = `✨ Thank you for subscribing!\n\nYour Jeevan Ka Jal account is ready. Start reading today:\n${shareLink}`;

                // Encode message for URL
                const encodedMessage = encodeURIComponent(message);

                // Create WhatsApp URL with the user's mobile number
                const whatsappUrl = `https://wa.me/${mobileNumber}?text=${encodedMessage}`;

                // Open WhatsApp
                window.open(whatsappUrl, '_blank');

            } catch (error) {
                console.error('Error sharing on WhatsApp:', error);
                alert('Failed to generate share link. Please try again.');
            }
        };

    <?php endif; ?>
</script>

<?php $this->load->view('user/footer'); ?>

</html>