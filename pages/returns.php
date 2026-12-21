<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Returns Policy';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container" style="max-width:760px;margin:60px auto;padding:0 24px 80px;">

  <h1 style="font-size:2rem;font-weight:800;margin-bottom:8px;">Returns Policy</h1>
  <p style="color:var(--text3);font-size:0.85rem;margin-bottom:40px;">Last updated: December 2024</p>

  <div style="display:flex;flex-direction:column;gap:32px;line-height:1.8;color:var(--text2);">

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Our Products</h2>
      <p>All LEGO sets sold by SwissBricks are brand new and sealed in their original factory packaging. We carefully inspect every item before dispatch to ensure it arrives in perfect condition.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">No Returns or Exchanges</h2>
      <p>Due to the nature of our products — rare and retired LEGO sets in original sealed packaging — we do not accept returns or exchanges. All sales are final. The condition and authenticity of the original packaging is essential to the value of these sets, so we cannot accept items back once dispatched.</p>
      <p style="margin-top:12px;">If you have ordered the wrong item, please contact us <strong style="color:var(--text1);">before your order is dispatched</strong> and we will do our best to help.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Damaged in Transit</h2>
      <p>If your order arrives with significant shipping damage, please contact us within <strong style="color:var(--text1);">48 hours</strong> of receipt at <a href="mailto:info@swiss-bricks.com" style="color:var(--accent);text-decoration:none;">info@swiss-bricks.com</a> with photos. We will assess each case individually.</p>
    </section>

    <section>
      <h2 style="font-size:1.1rem;font-weight:700;color:var(--text1);margin-bottom:12px;">Contact Us</h2>
      <p>For any questions about your order, please reach out to us at <a href="mailto:info@swiss-bricks.com" style="color:var(--accent);text-decoration:none;">info@swiss-bricks.com</a>. We aim to respond within one business day.</p>
    </section>

  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
