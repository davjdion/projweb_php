<?php
ob_start();
?>

<?php if (isset($error)): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card" style="max-width: 500px; margin: 2rem auto;">
    <h1>Login</h1>
    <p style="margin-bottom: 1.5rem; color: #666;">Please enter your credentials to continue.</p>
    
    <form method="POST" action="<?= url('login') ?>">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required placeholder="your.email@example.com">
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required placeholder="Enter your password">
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn" style="width: 100%;">Login</button>
        </div>
    </form>
    
    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #ddd; color: #666; font-size: 0.9rem;">
        <p><strong>Demo Accounts:</strong></p>
        <ul style="margin-left: 1.5rem; margin-top: 0.5rem;">
            <li>john.doe@example.com / password123</li>
            <li>jane.smith@example.com / securepass456</li>
            <li>alice.johnson@example.com / mypassword789</li>
        </ul>
    </div>
</div>

<?php
$content = ob_get_clean();
echo App\View::layout($title ?? 'Login', $content);

