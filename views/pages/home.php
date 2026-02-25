<?php
ob_start();
?>
<div class="card">
    <h1>Welcome to ProjWeb Shop</h1>
    <p style="margin: 1rem 0;">Your one-stop shop for musical instruments and audio equipment.</p>

    <div style="margin-top: 2rem;">
        <h2>Featured Categories</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-top: 1rem;">
            <div class="card" style="background-color: #ecf0f1;">
                <h3>🎸 Guitars</h3>
                <p>Premium guitars from top brands</p>
            </div>
            <div class="card" style="background-color: #ecf0f1;">
                <h3>🎹 Keyboards</h3>
                <p>Professional keyboards and synthesizers</p>
            </div>
            <div class="card" style="background-color: #ecf0f1;">
                <h3>🎤 Microphones</h3>
                <p>Studio-quality microphones</p>
            </div>
            <div class="card" style="background-color: #ecf0f1;">
                <h3>🎛️ Mixers</h3>
                <p>Professional mixing consoles</p>
            </div>
        </div>
    </div>

    <div style="margin-top: 2rem; text-align: center;">
        <a href="<?= url('products') ?>" class="btn" style="font-size: 1.1rem; padding: 0.75rem 2rem;">Browse All Products</a>
    </div>
</div>
<?php
$content = ob_get_clean();
echo App\View::layout($title ?? 'Home', $content);

