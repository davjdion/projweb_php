<?php
ob_start();
?>

<div style="margin-bottom: 1rem;">
    <a href="<?= url('products') ?>" style="color: #3498db; text-decoration: none;">&larr; Back to Products</a>
</div>

<?php if (isset($message)): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <div style="background-color: #ecf0f1; height: 400px; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 8rem;">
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
        </div>
        
        <div>
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            
            <?php if (!empty($product['description'])): ?>
                <p style="color: #666; margin: 1rem 0; font-size: 1.1rem;">
                    <?= htmlspecialchars($product['description']) ?>
                </p>
            <?php endif; ?>
            
            <?php if (isset($stock)): ?>
                <div style="margin: 2rem 0;">
                    <p style="font-size: 2rem; font-weight: bold; color: #27ae60;">
                        $<?= number_format($stock['unit_price'], 2) ?>
                    </p>
                    <p style="color: #666; font-size: 1.1rem; margin-top: 0.5rem;">
                        <?php if ($stock['cnt'] > 0): ?>
                            ✓ In Stock (<?= (int)$stock['cnt'] ?> available)
                        <?php else: ?>
                            ✗ Out of Stock
                        <?php endif; ?>
                    </p>
                </div>
                
                <?php if (isset($_SESSION['user']) && $stock['cnt'] > 0): ?>
                    <form method="POST" action="<?= url('cart/add') ?>">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                        <div class="form-group">
                            <label for="quantity">Quantity</label>
                            <input type="number" id="quantity" name="cnt" value="1" min="1" max="<?= $stock['cnt'] ?>" required>
                        </div>

                        <button type="submit" class="btn btn-success" style="width: 100%; font-size: 1.1rem; padding: 0.75rem;">
                            Add to Cart
                        </button>
                    </form>
                <?php elseif (!isset($_SESSION['user'])): ?>
                    <p style="padding: 1rem; background-color: #fff3cd; border-radius: 4px; color: #856404;">
                        Please <a href="<?= url('login') ?>" style="color: #856404; font-weight: bold;">login</a> to add items to your cart.
                    </p>
                <?php endif; ?>
            <?php else: ?>
                <p style="color: #e74c3c; font-weight: bold;">Stock information not available</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
echo App\View::layout($title ?? 'Product Details', $content);

