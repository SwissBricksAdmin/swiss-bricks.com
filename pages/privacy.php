<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Privacy Policy';
$pageDesc  = 'Privacy policy for SwissBricks — how we collect, use, and protect your personal data in accordance with Swiss data protection law.';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container" style="max-width:760px;margin:60px auto;padding:0 24px 80px;">

  <h1 style="font-size:2rem;font-weight:800;margin-bottom:8px;">Privacy Policy</h1>
  <p style="color:var(--text3);font-size:0.85rem;margin-bottom:40px;">Last updated: December 2024</p>

  <div style="display:flex;flex-direction:column;gap:32px;line-height:1.8;color:var(--text2);">

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Who We Are</h2>
      <p>SwissBricks is an online retailer of LEGO sets based in Zürich, Switzerland, operating at <a href="https://swiss-bricks.com" style="color:var(--accent);text-decoration:none;">swiss-bricks.com</a>. We are the data controller for the personal data described in this policy.</p>
      <p style="margin-top:12px;">Contact: <a href="mailto:info@swiss-bricks.com" style="color:var(--accent);text-decoration:none;">info@swiss-bricks.com</a></p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">What Data We Collect</h2>
      <p>When you create an account or place an order, we collect:</p>
      <ul style="margin-top:12px;padding-left:20px;display:flex;flex-direction:column;gap:6px;">
        <li>Name and email address</li>
        <li>Delivery address</li>
        <li>Order history and payment confirmation records</li>
        <li>Account login credentials (password stored as a secure hash — never in plain text)</li>
      </ul>
      <p style="margin-top:12px;">Payment card details are processed directly by <strong style="color:var(--text1);">Stripe</strong> and are never stored on our servers.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">How We Use Your Data</h2>
      <ul style="padding-left:20px;display:flex;flex-direction:column;gap:6px;">
        <li>To process and fulfil your orders</li>
        <li>To send order confirmation and shipping notifications</li>
        <li>To respond to enquiries and support requests</li>
        <li>To invite you to leave a review after a purchase</li>
        <li>To comply with legal obligations (e.g. accounting records)</li>
      </ul>
      <p style="margin-top:12px;">We do not sell your data to third parties. We do not use your data for advertising.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Third-Party Services</h2>
      <ul style="padding-left:20px;display:flex;flex-direction:column;gap:6px;">
        <li><strong style="color:var(--text1);">Stripe</strong> — payment processing. Subject to <a href="https://stripe.com/privacy" target="_blank" style="color:var(--accent);text-decoration:none;">Stripe's Privacy Policy</a>.</li>
        <li><strong style="color:var(--text1);">Swiss Post</strong> — delivery of physical orders.</li>
        <li><strong style="color:var(--text1);">Google</strong> — we use Google Search Console and Google Merchant Center to manage our online presence. No personal customer data is shared with Google.</li>
      </ul>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Cookies</h2>
      <p>We use only functional cookies required for the website to operate — specifically, a session cookie that keeps you logged in and maintains your shopping cart. We do not use tracking or advertising cookies.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Data Retention</h2>
      <p>Account data is retained for as long as your account is active. Order records are retained for 10 years as required by Swiss commercial law. You may request deletion of your account at any time by emailing <a href="mailto:info@swiss-bricks.com" style="color:var(--accent);text-decoration:none;">info@swiss-bricks.com</a>.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Your Rights</h2>
      <p>Under the Swiss Federal Act on Data Protection (nDSG), you have the right to access, correct, or delete your personal data, and to object to its processing. To exercise these rights, contact us at <a href="mailto:info@swiss-bricks.com" style="color:var(--accent);text-decoration:none;">info@swiss-bricks.com</a>.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Changes to This Policy</h2>
      <p>We may update this policy from time to time. The current version is always available at this URL with the date shown above.</p>
    </section>

  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
