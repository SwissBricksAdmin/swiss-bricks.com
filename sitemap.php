<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
require_once __DIR__ . '/includes/db.php';

$base = 'https://swiss-bricks.com';

ob_end_clean();
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= $base ?>/</loc><changefreq>weekly</changefreq><priority>1.0</priority></url>
  <url><loc><?= $base ?>/pages/shop.php</loc><changefreq>daily</changefreq><priority>0.9</priority></url>
<?php
$categories = $conn->query("SELECT slug FROM categories");
while ($cat = $categories->fetch_assoc()):
?>
  <url><loc><?= $base ?>/pages/shop.php?cat=<?= htmlspecialchars($cat['slug']) ?></loc><changefreq>weekly</changefreq><priority>0.7</priority></url>
<?php endwhile;

$products = $conn->query("SELECT slug, created_at FROM products WHERE stock > 0 ORDER BY id ASC");
while ($p = $products->fetch_assoc()):
    $lastmod = date('Y-m-d', strtotime($p['created_at'] ?? 'now'));
?>
  <url><loc><?= $base ?>/pages/product.php?slug=<?= htmlspecialchars($p['slug']) ?></loc><lastmod><?= $lastmod ?></lastmod><changefreq>weekly</changefreq><priority>0.8</priority></url>
<?php endwhile; ?>
</urlset>
