<?php
ob_start();
?>

<h1>Our Products</h1>

<?php if (isset($message)): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
    <?php if (empty($products)): ?>
        <div class="card">
            <p>No products available at the moment.</p>
        </div>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="card">
                <div style="background-color: #ecf0f1; height: 200px; border-radius: 4px; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                    <?php
                    // Simple emoji based on product name
                    $emoji = '🎵';
                    if (stripos($product['name'], 'guitar') !== false || stripos($product['name'], 'telecaster') !== false) {
                        $emoji = '🎸';
                    } elseif (stripos($product['name'], 'keyboard') !== false) {
                        $emoji = '🎹';
                    } elseif (stripos($product['name'], 'microphone') !== false) {
                        $emoji = '🎤';
                    } elseif (stripos($product['name'], 'mixer') !== false || stripos($product['name'], 'console') !== false) {
                        $emoji = '🎛️';
                    }
                    echo $emoji;
                    ?>
                </div>
                
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                
                <?php if (!empty($product['description'])): ?>
                    <p style="color: #666; margin: 0.5rem 0;"><?= htmlspecialchars($product['description']) ?></p>
                <?php endif; ?>
                
                <?php if (isset($product['unit_price'])): ?>
                    <p style="font-size: 1.5rem; font-weight: bold; color: #27ae60; margin: 1rem 0;">
                        $<?= number_format($product['unit_price'], 2) ?>
                    </p>
                    <p style="color: #666; font-size: 0.9rem;">
                        Stock: <?= (int)$product['cnt'] ?> available
                    </p>
                <?php endif; ?>
                
                <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                    <a href="<?= url('products/' . $product['id']) ?>" class="btn" style="flex: 1; text-align: center;">View Details</a>
                    <?php if (isset($_SESSION['user']) && isset($product['cnt']) && $product['cnt'] > 0): ?>
                        <form method="POST" action="<?= url('cart/add') ?>" style="flex: 1;">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="hidden" name="cnt" value="1">
                            <button type="submit" class="btn btn-success" style="width: 100%;">Add to Cart</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
echo App\View::layout($title ?? 'Products', $content);

