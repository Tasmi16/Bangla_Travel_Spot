<?php
require_once __DIR__.'/../includes/functions.php';
$page_title='Create Account';
require __DIR__.'/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-photo" style="background-image:url('https://images.unsplash.com/photo-1500375592092-40eb2168fd21?w=1200')">
        <h1>Bangla<br>Travel Spot</h1>
        <p>Create your account and start your journey.</p>
    </div>
    <div class="auth-panel">
        <h2>Create your account</h2>
        <p class="muted">Join and start planning your next trip.</p>
        <form method="post" class="form-card" data-preview-form>
            <label>Full Name<input name="name" required placeholder="Enter your name" autocomplete="name"></label>
            <label>Email Address<input type="email" name="email" required placeholder="Enter your email" autocomplete="email"></label>
            <label>Password
                <div class="password-field">
                    <input id="register-password" type="password" name="password" minlength="8" required placeholder="Create a password" autocomplete="new-password">
                    <button class="password-toggle" type="button" aria-controls="register-password" aria-label="Show password" aria-pressed="false">Show</button>
                </div>
            </label>
            <button class="btn btn-primary btn-block" type="submit">Create User Account</button>
            <p class="muted" data-form-notice aria-live="polite"></p>
        </form>
        <p class="center">Already have an account? <a href="login.php">User login</a></p>
    </div>
</section>
<?php require __DIR__.'/../includes/footer.php'; ?>
