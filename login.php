<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Insight Forge</title>
    <meta name="theme-color" content="#e35f26">

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <main class="login-page" id="main">
        <div class="login-card">
            <div class="container">

                <div class="panels">

                    <!-- Panel 1: Login -->
                    <div class="panel is-active" data-view="login" style="--idx:0">
                        <h2>Login</h2>
                        <form action="api/auth.php" method="post" data-auth-form="login">
                            <input type="hidden" name="action" value="login">
                            <div class="input-box">
                                <input type="email" id="login-email" name="email" autocomplete="email" required>
                                <label for="login-email">Email</label>
                            </div>
                            <div class="input-box">
                                <input type="password" id="login-password" name="password" autocomplete="current-password" required>
                                <label for="login-password">Password</label>
                            </div>
                            <div class="forgot-pass">
                                <a href="#" data-go="forgot">Forgot your password?</a>
                            </div>
                            <button type="submit" class="btn">Login</button>
                            <div class="switch-link">
                                <a href="#" data-go="signup">Signup</a>
                            </div>
                        </form>
                    </div>

                    <!-- Panel 2: Signup -->
                    <div class="panel compact" data-view="signup" style="--idx:1">
                        <h2>Signup</h2>
                        <form action="api/auth.php" method="post" data-auth-form="signup">
                            <input type="hidden" name="action" value="signup">
                            <div class="input-box">
                                <input type="text" id="signup-name" name="name" autocomplete="name" required>
                                <label for="signup-name">Full name</label>
                            </div>
                            <div class="input-box">
                                <input type="email" id="signup-email" name="email" autocomplete="email" required>
                                <label for="signup-email">Email</label>
                            </div>
                            <div class="input-box">
                                <input type="password" id="signup-password" name="password" minlength="8" autocomplete="new-password" required>
                                <label for="signup-password">Password</label>
                            </div>
                            <button type="submit" class="btn">Create account</button>
                            <p class="auth-status" role="status"></p>
                            <div class="switch-link">
                                <a href="#" data-go="login">Login</a>
                            </div>
                        </form>
                    </div>

                    <!-- Panel 3: Forgot password -->
                    <div class="panel" data-view="forgot" style="--idx:2">
                        <h2>Reset password</h2>
                        <form action="#">
                            <p class="hint">Enter your email and we will send you a link to reset your password.</p>
                            <div class="input-box">
                                <input type="email" id="forgot-email" autocomplete="email" required>
                                <label for="forgot-email">Email</label>
                            </div>
                            <button type="submit" class="btn">Send reset link</button>
                            <div class="switch-link">
                                <a href="#" data-go="login">Back to login</a>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <script src="login.js"></script>
</body>
</html>