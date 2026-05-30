<?php require BASE_PATH . '/view/layout/header.php'; ?>
<div class="auth-container">

    <div class="auth-card">

        <h2>Welcome Back</h2>
        <p class="auth-subtitle">Login to your Media Library account</p>

        <form method="POST" action="">

            <?php

            $errors = $_SESSION['errors'] ?? [];
            $old = $_SESSION['old'] ?? [];

            unset($_SESSION['errors']);
            unset($_SESSION['old']);

            ?>
            <div class="auth-group">
                <label>Email</label>

                <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">

                <?php if (!empty($errors['email'])): ?>
                    <small style="color:red">
                        <?= htmlspecialchars($errors['email']) ?>
                    </small>
                <?php endif; ?>
            </div>

            <div class="auth-group">
                <label>Password</label>

                <input type="password" name="password">

                <?php if (!empty($errors['password'])): ?>
                    <small style="color:red">
                        <?= htmlspecialchars($errors['password']) ?>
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