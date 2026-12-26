<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
require_once __DIR__ . '/includes/db.php';

$base = 'https://swiss-bricks.com';

$currency = (string)($conn->query("SELECT setting_value FROM settings WHERE setting_key='active_currency'")->fetch_row()[0] ?? 'CHF');

$products = $conn->query("
    SELECT p.*, c.name AS category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.stock > 0
    ORDER BY p.id ASC
");

ob_end_clean();
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">
  <channel>
    <title>SwissBricks</title>
    <link><?= $base ?></link>
    <description>Rare and retired LEGO sets in Switzerland</description>
<?php while ($p = $products->fetch_assoc()):
    $hasDeal  = !empty($p['deal_price']) && (empty($p['deal_end']) || strtotime($p['deal_end']) > time());
    $price    = $hasDeal ? (float)$p['deal_price'] : (float)$p['price'];
    $rawImg   = $p['image_url'] ?? '';
    if (str_starts_with($rawImg, 'http')) {
        $imageUrl = $rawImg;
    } elseif ($rawImg !== '') {
        // Strip local MAMP prefix e.g. /swissbricks/uploads/... → /uploads/...
        $imageUrl = $base . preg_replace('#^/swissbricks#', '', $rawImg);
    } else {
        $imageUrl = '';
    }
    $desc     = !empty($p['description']) ? strip_tags($p['description']) : $p['name'] . ' — sealed in original packaging.';
    $link     = $base . '/products/' . $p['slug'];
    preg_match('/^(\d+)/', $p['name'], $setMatch);
    $mpn      = $setMatch[1] ?? '';
?>
    <item>
      <g:id><?= (int)$p['id'] ?></g:id>
      <g:title><?= htmlspecialchars('LEGO ' . $p['name']) ?></g:title>
      <g:description><?= htmlspecialchars(mb_substr($desc, 0, 5000)) ?></g:description>
      <g:link><?= $link ?></g:link>
      <?php if ($imageUrl): ?><g:image_link><?= htmlspecialchars($imageUrl) ?></g:image_link><?php endif; ?>
      <g:availability>in_stock</g:availability>
      <g:price><?= number_format($price, 2, '.', '') ?> <?= $currency ?></g:price>
      <g:condition>new</g:condition>
      <g:brand>LEGO</g:brand>
      <?php if ($mpn): ?><g:mpn><?= htmlspecialchars($mpn) ?></g:mpn><?php endif; ?>
      <g:identifier_exists>FALSE</g:identifier_exists>
      <g:product_type><?= htmlspecialchars($p['category_name']) ?></g:product_type>
      <g:google_product_category>Toys &amp; Games &gt; Building Toys &gt; Building Sets</g:google_product_category>
    </item>
<?php endwhile; ?>
  </channel>
</rss>
