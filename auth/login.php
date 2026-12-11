<?php
require_once __DIR__.'/../includes/functions.php';
$page_title='User Login';
require __DIR__.'/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-photo" style="background-image:url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1200')">
        <h1>Welcome<br>back.</h1>
        <p>Sign in to continue planning your Bangladesh adventures.</p>
    </div>
    <div class="auth-panel">
        <span class="green"><b>Traveller account</b></span>
        <h2>User Login</h2>
        <p class="muted">Enter your details to preview the login form.</p>
        <form method="post" class="form-card" data-preview-form>
            <label>Email Address<input type="email" name="email" required autocomplete="username"></label>
            <label>Password
                <div class="password-field">
                    <input id="login-password" type="password" name="password" required autocomplete="current-password">
                    <button class="password-toggle" type="button" aria-controls="login-password" aria-label="Show password" aria-pressed="false">Show</button>
                </div>
            </label>
            <button class="btn btn-primary btn-block" type="submit">Login as User</button>
            <p class="muted" data-form-notice aria-live="polite"></p>
        </form>
        <p class="center">New here? <a href="register.php">Create a user account</a></p>
    </div>
</section>
<?php require __DIR__.'/../includes/footer.php'; ?>
