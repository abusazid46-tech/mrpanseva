<?php
include('../includes/session.php');
include('../includes/config.php');



include('header.php');


$phone  = $_SESSION['phone'];
?>
<style>
.custom-swal-popup { border-radius: 16px !important; overflow: hidden !important; background: transparent !important; padding: 0 !important; width: 340px !important; }
.swal2-html-container { margin: 0 !important; padding: 0 !important; overflow: hidden !important; }
.custom-swal-close { color: #4b4b4b !important; background: rgba(255,255,255,0.8) !important; border-radius: 50% !important; top: 8px !important; right: 8px !important; width: 30px !important; height: 30px !important; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }
.upi-container { background-color: #aeb4bc; border-radius: 16px; font-family: 'Arial', sans-serif; overflow: hidden; }
.upi-header { background: linear-gradient(to bottom, #f4f5f7, #e8eaed); color: #570fa3; font-weight: 800; font-size: 20px; padding: 16px 10px; text-align: center; }
.upi-merchant-bar { background: #570fa3; color: #ffffff; font-weight: bold; font-size: 15px; padding: 8px 10px; text-align: center; }
.upi-body { padding: 20px 25px; text-align: center; }
.upi-qr-box { background: #ffffff; padding: 10px; border-radius: 12px; border: 2px dashed #570fa3; display: inline-block; margin-bottom: 15px; }
.upi-qr-box img { width: 180px; height: 180px; display: block; }
.upi-amount-box { background: #ffffff; border-radius: 10px; padding: 12px; margin-bottom: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
.amount-text { color: #570fa3; font-weight: 900; font-size: 20px; letter-spacing: 0.5px; }
.timer-text { color: #d32f2f; font-weight: bold; font-size: 14px; margin-top: 4px; }
.upi-secure-badge { background: #e8f5e9; color: #2e7d32; border-radius: 6px; padding: 8px; font-size: 13px; font-weight: bold; margin-bottom: 15px; border: 1px solid #c8e6c9; }
.upi-footer-text { font-size: 11px; color: #5c636a; font-weight: 600; }
</style>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-success-subtle shadow-none me-3">
                        <span class="fas fa-wallet text-success fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Current Balance</h6>
                        <h4 class="text-success fw-bold mb-0">₹<?= round($udata['balance'], 2) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100 border-top border-4 border-primary">
            <div class="card-header bg-light border-bottom text-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-bolt me-2 text-warning"></i>Instant Wallet TopUp</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <form method="POST" autocomplete="off" id="topupForm">
                    <div class="mb-4">
                        <label class="form-label fs-10 text-900 fw-bold">Enter Amount (₹)</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white text-900 fw-bold">₹</span>
                            <input type="number" class="form-control shadow-sm fw-bold text-primary" placeholder="e.g. 50" name="amount" min="50" max="1000" required>
                            <input name="email" readonly type="hidden" class="form-control" value="<?php echo $udata['email']; ?>">
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg fw-semi-bold shadow-sm" id="topupBtn">
                            <i class="fas fa-qrcode me-2"></i>Generate QR & Pay
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100 border-top border-4 border-info">
            <div class="card-header bg-light border-bottom">
                <h6 class="mb-0 fw-bold"><i class="fas fa-history me-2 text-info"></i>Recent Transactions</h6>
            </div>
            <div class="card-body p-0 bg-white">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped table-hover fs-10 mb-0">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th class="ps-3">Date</th>
                                <th>Amount</th>
                                <th>Txn ID</th>
                                <th class="text-end pe-3">Status / Check</th>
                            </tr>
                        </thead>
                       <?php
    $res = mysqli_query($ak47_conn, "SELECT * FROM wallet WHERE phone='$phone' ORDER BY id DESC");
    if(mysqli_num_rows($res) > 0) {
        $i = 1;
        while($data = mysqli_fetch_assoc($res)) {
            // ... (Aapka existing tr code)
        }
    } else {
        echo "<tr><td colspan='5' class='text-center'>No transactions found yet.</td></tr>";
    }
    ?>
</tbody>
<?php
$res = mysqli_query($ak47_conn,"SELECT * FROM wallet WHERE phone='$phone' ORDER BY id DESC");
$i=1;
while($data = mysqli_fetch_assoc($res)){

// स्टेटस के आधार पर बूटस्ट्रैप क्लास और टेक्स्ट तय करना
if ($data['status'] == "success") {
    $badge_class = "badge-subtle-success text-success";
    $status_text = "Success";
} elseif ($data['status'] == "pending") {
    $badge_class = "badge-subtle-danger text-danger"; // पेंडिंग के लिए रेड (Danger)
    $status_text = "Pending";
} else {
    $badge_class = "badge-subtle-secondary text-muted"; // फेल या अन्य के लिए ग्रे
    $status_text = "Failed";
}

?>

                                                        <tr>
                                <td class="ps-3 py-2 text-600"><?php echo $data['txn_date'] ?? '-'; ?></td>
                                <td class="fw-bold text-success">₹<?php echo $data['amount']; ?></td>
                                <td class="text-500 font-monospace"><?php echo strtoupper($data['txn_id']); ?></td>
                                <td class="text-end pe-3">
                                   <span class="badge <?php echo $badge_class; ?>">
    <span class="status-<?php echo strtolower($status_text); ?>"><?php echo $status_text; ?></span>
</span>
<?php if ($data['status'] == 'pending'): ?>
                                   <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 ms-1 check-status-btn" data-order="<?php echo htmlspecialchars($data['txn_id']); ?>">Check</button>
<?php endif; ?>
                                </td>
                            </tr>
                            
                            <?php } ?>
                                                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- QR payment modal -->
<div class="modal fade" id="qrModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:360px;">
        <div class="modal-content upi-container border-0">
            <div class="upi-header">Scan &amp; Pay</div>
            <div class="upi-merchant-bar">UPI Instant Wallet TopUp</div>
            <div class="upi-body">
                <div class="upi-qr-box"><img id="qrImg" src="" alt="UPI QR"></div>
                <div class="upi-amount-box">
                    <div class="amount-text">&#8377; <span id="qrAmount">0</span></div>
                    <div class="timer-text">Expires in <span id="qrTimer">05:00</span></div>
                </div>
                <div class="upi-secure-badge" id="qrStatus"><span class="spinner-border spinner-border-sm me-1"></span> Waiting for payment...</div>
                <a href="#" target="_blank" rel="noopener" id="qrPayLink" class="btn btn-sm btn-light fw-bold w-100 mb-2 d-md-none">Open UPI App</a>
                <button type="button" class="btn btn-sm btn-outline-danger w-100" id="qrCancel">Cancel</button>
                <div class="upi-footer-text mt-2">Do not close this window until payment is confirmed.</div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById('topupForm');
    const btn = document.getElementById('topupBtn');
    const modalEl = document.getElementById('qrModal');
    const qrModal = new bootstrap.Modal(modalEl);
    let pollTimer = null, countTimer = null, orderId = null, busy = false;

    function stopTimers() { clearInterval(pollTimer); clearInterval(countTimer); pollTimer = countTimer = null; }
    function setStatus(html, cls) {
        const el = document.getElementById('qrStatus');
        el.className = 'upi-secure-badge ' + (cls || '');
        el.innerHTML = html;
    }

    async function checkStatus() {
        if (busy || !orderId) return;
        busy = true;
        try {
            const r = await fetch('../payment/status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'order_id=' + encodeURIComponent(orderId)
            });
            const d = await r.json();
            if (d.state === 'SUCCESS') {
                stopTimers();
                setStatus('<i class="fas fa-check-circle me-1"></i> Payment received!');
                confetti && confetti({particleCount: 120, spread: 70});
                setTimeout(() => { qrModal.hide(); Swal.fire('Success', 'Wallet credited successfully.', 'success').then(() => location.href = 'addwallet.php'); }, 800);
            } else if (d.state === 'FAILED') {
                stopTimers(); qrModal.hide();
                Swal.fire('Payment Failed', 'The payment was not completed.', 'error').then(() => location.href = 'addwallet.php');
            }
        } catch (e) { /* keep polling */ }
        busy = false;
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        btn.disabled = true;
        try {
            const r = await fetch('../payment/create.php', {method: 'POST', body: new FormData(form)});
            const d = await r.json();
            if (!d.ok) { Swal.fire('Error', d.message || 'Could not create order.', 'error'); return; }

            orderId = d.order_id;
            document.getElementById('qrImg').src = 'data:image/png;base64,' + d.qr;
            document.getElementById('qrAmount').textContent = d.amount;
            document.getElementById('qrPayLink').href = d.payment_url;
            setStatus('<span class="spinner-border spinner-border-sm me-1"></span> Waiting for payment...');
            qrModal.show();

            let left = 300;
            const timerEl = document.getElementById('qrTimer');
            timerEl.textContent = '05:00';
            countTimer = setInterval(() => {
                left--;
                timerEl.textContent = String(Math.floor(left / 60)).padStart(2, '0') + ':' + String(left % 60).padStart(2, '0');
                if (left <= 0) {
                    stopTimers(); qrModal.hide();
                    Swal.fire('Expired', 'QR expired. If you already paid, your wallet will update shortly.', 'warning').then(() => location.href = 'addwallet.php');
                }
            }, 1000);
            pollTimer = setInterval(checkStatus, 5000);
        } catch (err) {
            Swal.fire('Error', 'Network error. Please try again.', 'error');
        } finally {
            btn.disabled = false;
        }
    });

    document.getElementById('qrCancel').addEventListener('click', () => {
        stopTimers(); qrModal.hide(); location.href = 'addwallet.php';
    });


    // Manual "Check" button on pending transactions
    async function checkOrder(order) {
        const r = await fetch('../payment/status.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'order_id=' + encodeURIComponent(order)
        });
        return (await r.json()).state;
    }
    document.querySelectorAll('.check-status-btn').forEach(b => b.addEventListener('click', async () => {
        b.disabled = true; b.textContent = '...';
        try {
            const state = await checkOrder(b.dataset.order);
            if (state === 'SUCCESS') { Swal.fire('Success', 'Payment confirmed. Wallet credited.', 'success').then(() => location.reload()); }
            else if (state === 'PENDING') { Swal.fire('Pending', 'Payment not received yet. Try again after paying.', 'info'); }
            else if (state === 'FAILED') { Swal.fire('Failed', 'This payment failed.', 'error').then(() => location.reload()); }
            else { Swal.fire('Error', 'Could not verify right now. Try again.', 'error'); }
        } catch (e) { Swal.fire('Error', 'Network error.', 'error'); }
        b.disabled = false; b.textContent = 'Check';
    }));

    // Silently re-check the latest pending orders on page load (catches payments the modal missed)
    (async () => {
        const pend = [...document.querySelectorAll('.check-status-btn')].slice(0, 3);
        let credited = false;
        for (const b of pend) {
            try { if (await checkOrder(b.dataset.order) === 'SUCCESS') credited = true; } catch (e) {}
        }
        if (credited && !new URLSearchParams(location.search).get('txn_status')) location.href = 'addwallet.php?txn_status=SUCCESS';
    })();

    // Result of a gateway redirect (payment/txnResult.php)
    const st = new URLSearchParams(location.search).get('txn_status');
    if (st) {
        const m = {SUCCESS: ['success', 'Wallet credited successfully.'], ALREADY_DONE: ['info', 'This payment was already credited.'], PENDING: ['info', 'Payment is still pending.'], FAILED: ['error', 'Payment failed.']};
        const x = m[st] || m.FAILED;
        Swal.fire(st === 'SUCCESS' ? 'Success' : 'Payment', x[1], x[0]);
    }
});
</script>
<?php include('footer.php'); ?>