<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Shipping & Delivery';
$pageDesc  = 'Shipping information for SwissBricks. Fast Swiss Post delivery across Switzerland. CHF 4.50 flat rate. Orders dispatched within 1–2 business days.';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container" style="max-width:760px;margin:60px auto;padding:0 24px 80px;">

  <h1 style="font-size:2rem;font-weight:800;margin-bottom:8px;">Shipping &amp; Delivery</h1>
  <p style="color:var(--text3);font-size:0.85rem;margin-bottom:40px;">Last updated: December 2024</p>

  <div style="display:flex;flex-direction:column;gap:32px;line-height:1.8;color:var(--text2);">

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Delivery Area</h2>
      <p>We currently ship to addresses within <strong style="color:var(--text1);">Switzerland only</strong>. We do not offer international shipping at this time.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Shipping Cost</h2>
      <p>A flat shipping rate of <strong style="color:var(--text1);">CHF 4.50</strong> applies to all orders regardless of size or weight. There is no free shipping threshold at this time.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Carrier</h2>
      <p>All orders are shipped via <strong style="color:var(--text1);">Swiss Post</strong> economy parcel service. Swiss Post delivers to every address in Switzerland, including PO boxes.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Dispatch Time</h2>
      <p>Orders are processed and dispatched within <strong style="color:var(--text1);">1–2 business days</strong> of payment confirmation. Orders placed on weekends or public holidays are processed on the next business day.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Delivery Time</h2>
      <p>Swiss Post economy parcels typically arrive within <strong style="color:var(--text1);">2–4 business days</strong> after dispatch. Total delivery time from order to receipt is therefore <strong style="color:var(--text1);">3–6 business days</strong>.</p>
      <p style="margin-top:12px;">During peak periods (holidays, promotions) dispatch may take up to 3 business days.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Packaging</h2>
      <p>LEGO sets are carefully packaged to protect the original box during transit. For rare or high-value sets, we add additional padding and corner protection. We always aim to dispatch in the same condition as the original factory packaging.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Picture Proof</h2>
      <p>Upon request, we provide a picture of your order before dispatch, confirming the condition of the set and its original sealed packaging. Contact us at <a href="mailto:info@swiss-bricks.com" style="color:var(--accent);text-decoration:none;">info@swiss-bricks.com</a> when placing your order if you would like this.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Questions</h2>
      <p>For any shipping-related questions, contact us at <a href="mailto:info@swiss-bricks.com" style="color:var(--accent);text-decoration:none;">info@swiss-bricks.com</a>. We aim to respond within one business day.</p>
    </section>

  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
