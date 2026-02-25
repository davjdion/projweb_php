<?php
ob_start();
?>

<h1>Shopping Cart</h1>

<?php if (isset($message)): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<?php if (empty($cartItems)): ?>
    <div class="card">
        <p style="text-align: center; padding: 2rem; color: #666;">
            Your cart is empty. <a href="<?= url('products') ?>" style="color: #3498db;">Browse products</a> to get started!
        </p>
    </div>
<?php else: ?>
    <div class="card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="text-align: left; padding: 1rem;">Product</th>
                    <th style="text-align: center; padding: 1rem;">Price</th>
                    <th style="text-align: center; padding: 1rem;">Quantity</th>
                    <th style="text-align: center; padding: 1rem;">Subtotal</th>
                    <th style="text-align: center; padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                foreach ($cartItems as $item): 
                    $subtotal = $item['unit_price'] * $item['cnt'];
                    $total += $subtotal;
                ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 1rem;">
                            <strong><?= htmlspecialchars($item['product_name']) ?></strong>
                        </td>
                        <td style="text-align: center; padding: 1rem;">
                            $<?= number_format($item['unit_price'], 2) ?>
                        </td>
                        <td style="text-align: center; padding: 1rem;">
                            <form method="POST" action="<?= url('cart/update/' . $item['id']) ?>" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                <input type="number" name="cnt" value="<?= $item['cnt'] ?>" min="1" max="<?= $item['stock_cnt'] ?>"
                                       style="width: 60px; padding: 0.25rem; text-align: center;">
                                <button type="submit" class="btn" style="padding: 0.25rem 0.5rem; font-size: 0.9rem;">Update</button>
                            </form>
                        </td>
                        <td style="text-align: center; padding: 1rem; font-weight: bold;">
                            $<?= number_format($subtotal, 2) ?>
                        </td>
                        <td style="text-align: center; padding: 1rem;">
                            <form method="POST" action="<?= url('cart/remove/' . $item['id']) ?>" style="display: inline;">
                                <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.9rem;">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="border-top: 2px solid #ddd;">
                    <td colspan="3" style="text-align: right; padding: 1rem; font-weight: bold; font-size: 1.2rem;">
                        Total:
                    </td>
                    <td style="text-align: center; padding: 1rem; font-weight: bold; font-size: 1.2rem; color: #27ae60;">
                        $<?= number_format($total, 2) ?>
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        
        <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
            <a href="<?= url('products') ?>" class="btn" style="background-color: #95a5a6;">Continue Shopping</a>
            <button class="btn btn-success" style="font-size: 1.1rem; padding: 0.75rem 2rem;">Proceed to Checkout</button>
        </div>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
echo App\View::layout($title ?? 'Shopping Cart', $content);

