<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$adminTitle = 'Settings';
$msg        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    $keys = ['active_currency', 'stripe_publishable_key', 'stripe_secret_key', 'stripe_webhook_secret', 'review_voucher_enabled', 'review_voucher_amount', 'review_voucher_min_spend', 'review_voucher_expiry_months', 'trustpilot_url', 'trustpilot_businessunit_id', 'trustpilot_score', 'trustpilot_review_count'];
    // Checkbox: if unchecked it won't be in POST — force to '0'
    if (!isset($_POST['review_voucher_enabled'])) $_POST['review_voucher_enabled'] = '0';
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            $val  = $conn->real_escape_string(trim($_POST[$key]));
            $conn->query("INSERT INTO settings (setting_key, setting_value) VALUES ('$key','$val') ON DUPLICATE KEY UPDATE setting_value='$val'");
        }
    }
    $msg = 'Settings saved.';
}

// Fetch current settings
$settingsRows = $conn->query("SELECT setting_key, setting_value FROM settings");
$settings     = [];
while ($row = $settingsRows->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

require_once __DIR__ . '/layout.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>

<form method="POST">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

    <!-- Currency -->
    <div class="admin-card">
      <div class="admin-card-header"><div class="admin-card-title">💱 Currency</div></div>
      <div style="padding:24px;">
        <div class="form-group">
          <label>Active Currency</label>
          <select name="active_currency" class="form-control">
            <?php foreach (['CHF' => 'Swiss Franc (CHF)'] as $code => $label): ?>
              <option value="<?= $code ?>" <?= ($settings['active_currency'] ?? 'CHF') === $code ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <p style="font-size:0.8rem;color:var(--text3);">All prices in the database are stored in CHF. Currently only CHF is supported.</p>
      </div>
    </div>

    <!-- Stripe -->
    <div class="admin-card">
      <div class="admin-card-header"><div class="admin-card-title">💳 Stripe Payment</div></div>
      <div style="padding:24px;">
        <div class="form-group">
          <label>Publishable Key <span style="color:var(--text3);font-weight:400;">(pk_test_…)</span></label>
          <input type="text" name="stripe_publishable_key" class="form-control"
                 placeholder="pk_test_…"
                 value="<?= htmlspecialchars($settings['stripe_publishable_key'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Secret Key <span style="color:var(--text3);font-weight:400;">(sk_test_…)</span></label>
          <input type="text" name="stripe_secret_key" class="form-control"
                 placeholder="sk_test_…"
                 value="<?= htmlspecialchars($settings['stripe_secret_key'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Webhook Secret <span style="color:var(--text3);font-weight:400;">(optional)</span></label>
          <input type="text" name="stripe_webhook_secret" class="form-control"
                 placeholder="whsec_…"
                 value="<?= htmlspecialchars($settings['stripe_webhook_secret'] ?? '') ?>">
        </div>
        <div style="font-size:0.78rem;color:var(--text3);padding:10px;background:var(--surface2);border-radius:8px;">
          Get your keys from <strong>dashboard.stripe.com</strong> → Developers → API keys.<br>
          Enable Test Mode to use test keys.
        </div>
      </div>
    </div>

  </div>

  <!-- Review Reward -->
  <?php $voucherEnabled = ($settings['review_voucher_enabled'] ?? '1') === '1'; ?>
  <div class="admin-card" style="margin-top:0;">
    <div class="admin-card-header" style="display:flex;align-items:center;justify-content:space-between;">
      <div class="admin-card-title">⭐ Review Reward</div>
      <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin:0;">
        <span style="font-size:0.82rem;color:var(--text2);" id="voucher-toggle-label"><?= $voucherEnabled ? 'Voucher enabled' : 'Voucher disabled' ?></span>
        <div style="position:relative;width:44px;height:24px;">
          <input type="checkbox" name="review_voucher_enabled" value="1" id="voucher-toggle"
                 <?= $voucherEnabled ? 'checked' : '' ?>
                 style="opacity:0;width:0;height:0;position:absolute;">
          <span id="voucher-toggle-track" style="position:absolute;inset:0;border-radius:24px;background:<?= $voucherEnabled ? '#ED1E28' : '#2a2a3a' ?>;transition:background 0.2s;cursor:pointer;" onclick="document.getElementById('voucher-toggle').click()"></span>
          <span id="voucher-toggle-thumb" style="position:absolute;top:3px;left:<?= $voucherEnabled ? '23px' : '3px' ?>;width:18px;height:18px;border-radius:50%;background:#fff;transition:left 0.2s;pointer-events:none;"></span>
        </div>
      </label>
    </div>
    <div id="voucher-fields" style="padding:24px;display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;<?= $voucherEnabled ? '' : 'opacity:0.4;pointer-events:none;' ?>">
      <div class="form-group" style="margin:0;">
        <label>Voucher Amount (CHF)</label>
        <input type="number" step="0.01" min="0" name="review_voucher_amount" class="form-control"
               value="<?= htmlspecialchars($settings['review_voucher_amount'] ?? '5.00') ?>">
        <small style="color:var(--text3);">Amount given when a customer leaves a review.</small>
      </div>
      <div class="form-group" style="margin:0;">
        <label>Minimum Order Spend (CHF)</label>
        <input type="number" step="0.01" min="0" name="review_voucher_min_spend" class="form-control"
               value="<?= htmlspecialchars($settings['review_voucher_min_spend'] ?? '100.00') ?>">
        <small style="color:var(--text3);">Voucher applies on orders above this amount.</small>
      </div>
      <div class="form-group" style="margin:0;">
        <label>Voucher Expiry</label>
        <select name="review_voucher_expiry_months" class="form-control">
          <?php foreach ([1, 3, 6, 9, 12] as $m): ?>
            <option value="<?= $m ?>" <?= (int)($settings['review_voucher_expiry_months'] ?? 6) === $m ? 'selected' : '' ?>>
              <?= $m ?> month<?= $m > 1 ? 's' : '' ?>
            </option>
          <?php endforeach; ?>
        </select>
        <small style="color:var(--text3);">How long the voucher stays valid after issue.</small>
      </div>
    </div>
    <div style="padding:0 24px 20px;font-size:0.8rem;color:var(--text3);">
      When an order is marked <strong>Delivered</strong>, the customer receives a review invite email.
      <?= $voucherEnabled ? 'With vouchers <strong>enabled</strong>, the email promises a reward and a pending entry appears in <a href="' . BASE_URL . '/admin/reviews.php" style="color:var(--accent);">Reviews</a> for you to approve.' : 'With vouchers <strong>disabled</strong>, the email just asks for feedback — no reward is promised.' ?>
    </div>
  </div>
  <script>
  (function(){
    var toggle = document.getElementById('voucher-toggle');
    var track  = document.getElementById('voucher-toggle-track');
    var thumb  = document.getElementById('voucher-toggle-thumb');
    var fields = document.getElementById('voucher-fields');
    var label  = document.getElementById('voucher-toggle-label');
    toggle.addEventListener('change', function(){
      var on = this.checked;
      track.style.background = on ? '#ED1E28' : '#2a2a3a';
      thumb.style.left       = on ? '23px' : '3px';
      fields.style.opacity        = on ? '1'    : '0.4';
      fields.style.pointerEvents  = on ? ''     : 'none';
      label.textContent = on ? 'Voucher enabled' : 'Voucher disabled';
    });
  })();
  </script>

  <!-- Trustpilot -->
  <div class="admin-card" style="margin-top:0;">
    <div class="admin-card-header"><div class="admin-card-title">⭐ Trustpilot</div></div>
    <div style="padding:24px;display:grid;grid-template-columns:1fr 1fr;gap:20px;">
      <div class="form-group" style="margin:0;">
        <label>Trustpilot Review URL</label>
        <input type="url" name="trustpilot_url" class="form-control" placeholder="https://www.trustpilot.com/review/swiss-bricks.com"
               value="<?= htmlspecialchars($settings['trustpilot_url'] ?? '') ?>">
        <small style="color:var(--text3);">Added as a second button in the review invite email.</small>
      </div>
      <div class="form-group" style="margin:0;">
        <label>Trustpilot Business Unit ID</label>
        <input type="text" name="trustpilot_businessunit_id" class="form-control" placeholder="e.g. 64a1b2c3d4e5f6a7b8c9d0e1"
               value="<?= htmlspecialchars($settings['trustpilot_businessunit_id'] ?? '') ?>">
        <small style="color:var(--text3);">Found in Trustpilot Business → Integrations.</small>
      </div>
      <div class="form-group" style="margin:0;">
        <label>Trustpilot Score</label>
        <input type="number" step="0.1" min="1" max="5" name="trustpilot_score" class="form-control" placeholder="e.g. 4.8"
               value="<?= htmlspecialchars($settings['trustpilot_score'] ?? '') ?>">
        <small style="color:var(--text3);">Your current TrustScore (1–5). Update this manually from your Trustpilot dashboard.</small>
      </div>
      <div class="form-group" style="margin:0;">
        <label>Trustpilot Review Count</label>
        <input type="number" min="0" name="trustpilot_review_count" class="form-control" placeholder="e.g. 142"
               value="<?= htmlspecialchars($settings['trustpilot_review_count'] ?? '') ?>">
        <small style="color:var(--text3);">Total number of Trustpilot reviews. Update manually.</small>
      </div>
    </div>
  </div>

  <!-- Stripe test cards reference -->
  <div class="admin-card" style="margin-top:0;">
    <div class="admin-card-header"><div class="admin-card-title">🧪 Stripe Test Cards</div></div>
    <table class="admin-table">
      <thead><tr><th>Card Type</th><th>Number</th><th>Expiry</th><th>CVC</th></tr></thead>
      <tbody>
        <tr><td>Visa (success)</td><td style="font-family:monospace;">4242 4242 4242 4242</td><td>12/25</td><td>123</td></tr>
        <tr><td>Mastercard</td><td style="font-family:monospace;">5555 5555 5555 4444</td><td>12/25</td><td>123</td></tr>
        <tr><td>Amex</td><td style="font-family:monospace;">3782 8224 6310 005</td><td>12/25</td><td>1234</td></tr>
        <tr><td style="color:var(--accent);">Declined</td><td style="font-family:monospace;">4000 0000 0000 0002</td><td>12/25</td><td>123</td></tr>
      </tbody>
    </table>
  </div>

  <div style="margin-top:8px;">
    <button type="submit" name="save_settings" class="btn btn-primary" style="padding:12px 28px;">Save All Settings</button>
  </div>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
