<?php require BASE_PATH . '/view/layout/header.php'; ?>
<div class="auth-container">

    <div class="auth-card">

        <h2>Welcome Back</h2>
        <p class="auth-subtitle">Login to your Media Library account</p>

        <form method="POST" action="">

            <div class="auth-group">
                <label>Email</label>

                <input type="email" name="email">

                <?php if (!empty($error['email'])): ?>
                    <small style="color:red">
                        <?= htmlspecialchars($error['email']) ?>
                    </small>
                <?php endif; ?>
            </div>

            <div class="auth-group">
                <label>Password</label>

                <input type="password" name="password">

                <?php if (!empty($error['password'])): ?>
                    <small style="color:red">
                        <?= htmlspecialchars($error['password']) ?>
                    </small>
                <?php endif; ?>
            </div>

            <button class="auth-btn" type="submit">
                Login
            </button>

        </form>

        <div class="auth-footer">
            Don't have an account?
            <a href="index.php?page=register">Create account</a>
        </div>

    </div>

</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>