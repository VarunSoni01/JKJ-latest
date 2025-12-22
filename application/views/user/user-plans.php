<?php
defined('BASEPATH') or exit('No direct script access allowed');
$page_title = 'Plans';
$this->load->view('user/header', ['page_title' => $page_title]);
?>
<style>
    .hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 26px
    }

    .hero .left h1 {
        margin: 0;
        font-size: 30px;
        color: var(--text)
    }

    .hero .left p {
        margin: 6px 0 0;
        color: var(--muted)
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px
    }

    .card {
        background: var(--card);
        border-radius: var(--radius);
        padding: 20px;
        border: 1px solid rgba(18, 24, 32, 0.04);
        box-shadow: var(--shadow);
        transition: transform .18s ease, box-shadow .18s ease
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 50px rgba(18, 24, 32, 0.08)
    }

    .card .title {
        display: flex;
        align-items: center;
        justify-content: space-between
    }

    .card h3 {
        margin: 0;
        font-size: 18px;
        color: var(--text)
    }

    .badge {
        font-size: 13px;
        padding: 6px 10px;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--accent-gold), var(--accent-orange));
        color: #2b1b00;
        font-weight: 700
    }

    .price {
        font-weight: 800;
        font-size: 22px;
        margin-top: 12px;
        color: var(--text)
    }

    .per {
        color: var(--muted);
        font-size: 13px;
        margin-left: 8px;
        font-weight: 600
    }

    .features {
        margin-top: 14px;
        margin-bottom: 16px
    }

    .features li {
        margin: 8px 0;
        color: var(--text);
        display: flex;
        gap: 10px;
        align-items: flex-start
    }

    .features svg {
        flex: 0 0 18px;
        margin-top: 3px;
        fill: var(--accent-gold)
    }

    .actions {
        display: flex;
        gap: 12px;
        align-items: center
    }

    .btn {
        background: linear-gradient(90deg, var(--accent-gold), var(--accent-deep));
        color: #291900;
        padding: 10px 14px;
        border-radius: 10px;
        border: 0;
        cursor: pointer;
        font-weight: 800;
        box-shadow: 0 8px 20px rgba(255, 150, 50, 0.08)
    }

    .btn.secondary {
        background: transparent;
        color: var(--accent-orange);
        border: 1px solid rgba(255, 170, 80, 0.08)
    }

    /* Modal */
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(14, 18, 26, 0.35);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px
    }

    .modal {
        background: var(--card);
        border-radius: 12px;
        max-width: 520px;
        width: 100%;
        padding: 20px;
        box-shadow: 0 30px 80px rgba(14, 18, 26, 0.12);
        border: 1px solid rgba(18, 24, 32, 0.04)
    }

    .modal h4 {
        margin: 0 0 8px;
        color: var(--text)
    }

    .modal .row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 10px 0
    }

    .mono {
        font-family: Menlo, monospace;
        background: #fbfaf7;
        padding: 8px;
        border-radius: 8px;
        border: 1px solid rgba(18, 24, 32, 0.04);
        color: var(--text)
    }

    .toast {
        position: fixed;
        right: 20px;
        bottom: 20px;
        background: linear-gradient(90deg, var(--accent-deep), var(--accent-gold));
        color: #2b1b00;
        padding: 12px 16px;
        border-radius: 12px;
        display: none;
        font-weight: 700
    }

    /* Full Page Spinner */
    .payment-spinner-overlay {
        position: fixed;
        inset: 0;
        background: rgba(255, 250, 245, 0.95);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        flex-direction: column;
        gap: 20px;
    }

    .payment-spinner {
        width: 60px;
        height: 60px;
        border: 4px solid rgba(255, 191, 59, 0.2);
        border-top: 4px solid var(--accent-orange);
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .payment-spinner-text {
        color: var(--text);
        font-size: 16px;
        font-weight: 600;
    }

    @media (max-width:480px) {
        .hero {
            flex-direction: column;
            align-items: flex-start
        }

        .hero .left h1 {
            font-size: 22px
        }
    }
</style>

<div class="hero">
    <div class="left">
        <h1>Choose a plan</h1>
        <p>Simple, transparent pricing. Upgrade anytime. Secure payments via PhonePe.</p>
    </div>
    <div class="right">
        <span style="color:var(--muted)">Need help?</span>
        <a href="tel:+919179185316" class="btn secondary" style="margin-left:10px">Contact Sales</a>
    </div>
</div>

<div class="grid" style="margin-bottom: 30px;">
    <?php foreach ($plans as $plan): ?>
        <div class="card" data-planid="<?php echo htmlspecialchars($plan['id']); ?>">
            <div class="title">
                <h3><?php echo htmlspecialchars($plan['name']); ?></h3>
                <div class="badge">Best value</div>
            </div>

            <div class="price">₹<?php echo number_format($plan['price'], 0); ?><span class="per">/ one-year</span></div>

            <ul class="features">
                <?php foreach ($plan['features'] as $f): ?>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M9 16.2l-3.5-3.5L4 14.2 9 19.2 20 8.2 18.6 6.8z" />
                        </svg>
                        <span><?php echo htmlspecialchars($f); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="actions">
                <button class="btn purchase" data-amount="<?php echo intval($plan['price']); ?>" data-planid="<?php echo htmlspecialchars($plan['id']); ?>">Purchase</button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Modal -->
<div class="modal-backdrop" id="modalBackdrop">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <button id="modalClose" style="float:right;border:0;background:transparent;font-size:18px;cursor:pointer">&times;</button>
        <h4 id="modalTitle">Confirm purchase</h4>
        <div id="modalBody">
            <div class="row"><strong>Plan</strong><span id="m_plan"></span></div>
            <div class="row"><strong>Amount</strong><span id="m_amount" class="mono"></span></div>
            <div class="row"><strong>Order ID</strong><span id="m_order" class="mono"></span></div>
            <div style="margin-top:16px">
                <label for="mobileNumber" style="display:block;margin-bottom:6px;font-weight:600;color:var(--text)">Mobile Number <span style="color:#c53030">*</span></label>
                <input type="tel" id="mobileNumber" placeholder="Enter 10-digit mobile number" maxlength="10" style="width:100%;padding:10px 12px;border:1px solid rgba(18,24,32,0.08);border-radius:8px;font-size:14px;font-family:inherit;box-sizing:border-box" />
                <div id="mobileError" style="color:#c53030;font-size:12px;margin-top:4px;display:none"></div>
            </div>
        </div>
        <div style="margin-top:12px;display:flex;gap:12px;justify-content:flex-end">
            <button id="btnCancel" class="btn secondary">Cancel</button>
            <button id="btnConfirm" class="btn" disabled style="opacity:0.5;cursor:not-allowed">Pay now</button>
        </div>
        <div id="modalResult" style="margin-top:12px;display:none"></div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script>
    (function() {
        const modal = document.getElementById('modalBackdrop');
        const mPlan = document.getElementById('m_plan');
        const mAmount = document.getElementById('m_amount');
        const mOrder = document.getElementById('m_order');
        const mobileNumber = document.getElementById('mobileNumber');
        const mobileError = document.getElementById('mobileError');
        const btnConfirm = document.getElementById('btnConfirm');
        const btnCancel = document.getElementById('btnCancel');
        const modalClose = document.getElementById('modalClose');
        const modalResult = document.getElementById('modalResult');
        const toast = document.getElementById('toast');

        let current = {};

        function showToast(msg, timeout = 3000) {
            toast.textContent = msg;
            toast.style.display = 'block';
            setTimeout(() => toast.style.display = 'none', timeout);
        }

        function validateMobile(mobile) {
            const regex = /^[6-9]\d{9}$/;
            return regex.test(mobile);
        }

        function updatePayButton() {
            const mobile = mobileNumber.value.trim();
            if (validateMobile(mobile)) {
                btnConfirm.disabled = false;
                btnConfirm.style.opacity = '1';
                btnConfirm.style.cursor = 'pointer';
                mobileError.style.display = 'none';
            } else {
                btnConfirm.disabled = true;
                btnConfirm.style.opacity = '0.5';
                btnConfirm.style.cursor = 'not-allowed';
                if (mobile.length > 0) {
                    mobileError.textContent = 'Please enter a valid 10-digit mobile number';
                    mobileError.style.display = 'block';
                } else {
                    mobileError.style.display = 'none';
                }
            }
        }

        function openModal(planId, planName, amount) {
            current = {
                planId,
                planName,
                amount
            };
            mPlan.textContent = planName;
            mAmount.textContent = '₹' + (amount / 100).toFixed(2);
            mOrder.textContent = planId + '_' + Date.now();
            mobileNumber.value = '';
            mobileError.style.display = 'none';
            btnConfirm.disabled = true;
            btnConfirm.style.opacity = '0.5';
            btnConfirm.style.cursor = 'not-allowed';
            modal.style.display = 'flex';
            modalResult.style.display = 'none';
        }

        function closeModal() {
            modal.style.display = 'none';
            mobileNumber.value = '';
            mobileError.style.display = 'none';
        }

        mobileNumber.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^\d]/g, '');
            updatePayButton();
        });

        mobileNumber.addEventListener('blur', updatePayButton);

        document.querySelectorAll('.purchase').forEach(btn => {
            btn.addEventListener('click', e => {
                const planId = btn.getAttribute('data-planid');
                const amount = parseInt(btn.getAttribute('data-amount')) * 100; // convert to paise
                const card = btn.closest('.card');
                const planName = card.querySelector('h3').textContent.trim();
                openModal(planId, planName, amount);
            });
        });

        btnCancel.addEventListener('click', closeModal);
        modalClose.addEventListener('click', closeModal);

        btnConfirm.addEventListener('click', function() {
            const mobile = mobileNumber.value.trim();
            if (!validateMobile(mobile)) {
                showToast('Please enter a valid mobile number');
                return;
            }

            // Show full page spinner before fetch
            document.getElementById('paymentSpinner').style.display = 'flex';
            closeModal();

            btnConfirm.disabled = true;
            btnConfirm.textContent = 'Processing...';
            const payload = {
                merchantOrderId: mOrder.textContent,
                amount: current.amount,
                planId: current.planId,
                customer: {
                    name: 'Guest',
                    mobile: mobile
                }
            };

            fetch('<?php echo site_url('api/phonepe/initiate'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            }).then(r => r.json()).then(data => {
                if (data.error || !data.success) {
                    modalResult.style.display = 'block';
                    modalResult.innerHTML = '<div style="color:#c53030">Error: ' + (data.error || data.message || 'Unknown') + '</div>';
                    showToast('Payment initiation failed');
                } else {
                    if (data.success && data.redirectUrl) {
                        showToast('Redirecting to PhonePe...');
                        // Redirect after a brief delay
                        setTimeout(() => {
                            const proxyRedirectUrl = 'https://parinayparichay.jeevankajal.org/phonepe-redirect.html?url=' + encodeURIComponent(data.redirectUrl);
                            window.location.href = proxyRedirectUrl;
                        }, 500);
                        return;
                    }
                    modalResult.style.display = 'block';
                    modalResult.innerHTML = '<div style="color:var(--success)">Initiated (no redirect URL returned)</div><pre style="background:#f7fafc;padding:10px;border-radius:8px;border:1px solid #eef2f7">' + JSON.stringify(data, null, 2) + '</pre>';
                    showToast('Initiation successful');
                }
            }).catch(err => {
                modalResult.style.display = 'block';
                modalResult.innerHTML = '<div style="color:#c53030">Network error</div>';
                showToast('Network error');
            }).finally(() => {
                // Hide spinner and reset button in finally block (only if not redirecting)
                if (!document.getElementById('paymentSpinner').style.display.includes('flex')) {
                    btnConfirm.disabled = false;
                    btnConfirm.textContent = 'Pay now';
                }
                // Only hide spinner if we're not redirecting
                const spinnerElement = document.getElementById('paymentSpinner');
                if (spinnerElement.style.display === 'flex') {
                    setTimeout(() => {
                        spinnerElement.style.display = 'none';
                        btnConfirm.disabled = false;
                        btnConfirm.textContent = 'Pay now';
                    }, 100);
                }
            });
        });

        // close modal on backdrop click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });
    })();
</script>

<!-- Full Page Payment Spinner -->
<div class="payment-spinner-overlay" id="paymentSpinner">
    <div class="payment-spinner"></div>
    <div class="payment-spinner-text">Processing payment...</div>
</div>

<?php $this->load->view('user/footer'); ?>

</html>