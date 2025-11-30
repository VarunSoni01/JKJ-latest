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
            <div class="redirect-message" id="redirectMessage">
                Redirecting to dashboard in <span id="countdown">3</span> seconds...
            </div>
            <div class="actions">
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

        // Auto-redirect to dashboard after 3 seconds
        let countdown = 3;
        const countdownElement = document.getElementById('countdown');
        const redirectInterval = setInterval(() => {
            countdown--;
            if (countdownElement) {
                countdownElement.textContent = countdown;
            }
            if (countdown <= 0) {
                clearInterval(redirectInterval);
                window.location.href = '<?php echo site_url('campaigns'); ?>';
            }
        }, 1000);

    <?php endif; ?>
</script>

<?php $this->load->view('user/footer'); ?>

</html>