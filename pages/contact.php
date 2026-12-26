<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Contact Us';
$pageDesc  = 'Get in touch with SwissBricks. Email us at info@swiss-bricks.com — we aim to respond within one business day.';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container" style="max-width:760px;margin:60px auto;padding:0 24px 80px;">

  <h1 style="font-size:2rem;font-weight:800;margin-bottom:8px;">Contact Us</h1>
  <p style="color:var(--text2);font-size:1rem;margin-bottom:40px;line-height:1.7;">We're happy to answer questions about products, orders, or anything else. Reach out and we'll get back to you within one business day.</p>

  <div style="display:flex;flex-direction:column;gap:24px;">

    <div style="background:var(--surface2);border:1px solid var(--border);border-radius:16px;padding:28px 32px;display:flex;flex-direction:column;gap:20px;">

      <div style="display:flex;align-items:flex-start;gap:16px;">
        <div style="width:40px;height:40px;border-radius:10px;background:var(--accent);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
        <div>
          <div style="font-weight:700;color:var(--text1);margin-bottom:4px;">Email</div>
          <a href="mailto:info@swiss-bricks.com" style="color:var(--accent);text-decoration:none;font-size:1rem;">info@swiss-bricks.com</a>
          <p style="color:var(--text3);font-size:0.85rem;margin-top:4px;">We respond within one business day.</p>
        </div>
      </div>

      <div style="border-top:1px solid var(--border);padding-top:20px;display:flex;align-items:flex-start;gap:16px;">
        <div style="width:40px;height:40px;border-radius:10px;background:var(--surface3);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--text2)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <div>
          <div style="font-weight:700;color:var(--text1);margin-bottom:4px;">Location</div>
          <p style="color:var(--text2);font-size:1rem;">Zürich, Switzerland</p>
          <p style="color:var(--text3);font-size:0.85rem;margin-top:4px;">Online store — no walk-in visits.</p>
        </div>
      </div>

      <div style="border-top:1px solid var(--border);padding-top:20px;display:flex;align-items:flex-start;gap:16px;">
        <div style="width:40px;height:40px;border-radius:10px;background:var(--surface3);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--text2)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
          <div style="font-weight:700;color:var(--text1);margin-bottom:4px;">Business Hours</div>
          <p style="color:var(--text2);font-size:1rem;">Monday – Friday</p>
          <p style="color:var(--text3);font-size:0.85rem;margin-top:4px;">Orders are processed on business days only.</p>
        </div>
      </div>

    </div>

    <div style="background:var(--surface2);border:1px solid var(--border);border-radius:16px;padding:28px 32px;">
      <h2 style="font-size:1rem;font-weight:700;color:var(--text1);margin-bottom:16px;">Common Questions</h2>
      <div style="display:flex;flex-direction:column;gap:14px;color:var(--text2);font-size:0.95rem;line-height:1.7;">
        <div>
          <strong style="color:var(--text1);">Where is my order?</strong><br>
          Orders dispatch within 1–2 business days. See our <a href="<?= BASE_URL ?>/shipping" style="color:var(--accent);text-decoration:none;">Shipping page</a> for delivery times.
        </div>
        <div>
          <strong style="color:var(--text1);">Can I return a set?</strong><br>
          Please read our <a href="<?= BASE_URL ?>/returns" style="color:var(--accent);text-decoration:none;">Returns Policy</a> before getting in touch.
        </div>
        <div>
          <strong style="color:var(--text1);">Do you ship internationally?</strong><br>
          Switzerland only at this time.
        </div>
        <div>
          <strong style="color:var(--text1);">Are the sets genuine LEGO?</strong><br>
          Yes — all sets are 100% authentic LEGO, brand new and sealed in original factory packaging.
        </div>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
