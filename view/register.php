<?php require BASE_PATH . '/view/layout/header.php'; ?>
<div class="auth-container">

    <div class="auth-card">

        <h2>Create Account</h2>
        <p class="auth-subtitle">Join the Media Library </p>


        <?php if (!empty($success)): ?>
            <div class="auth-success">
                Registration successful!
                <a href="index.php?page=login">Login here</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="auth-group">
                <label>Name</label>

                <input type="text" name="name">

                <?php if (!empty($error['name'])): ?>
                    <small style="color:red">
                        <?= htmlspecialchars($error['name']) ?>
                    </small>
                <?php endif; ?>
            </div>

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

            <div class="auth-group">
                <label>Confirm Password</label>

                <input type="password" name="confirm_password">

                <?php if (!empty($error['confirm_password'])): ?>
                    <small style="color:red">
                        <?= htmlspecialchars($error['confirm_password']) ?>
                    </small>
                <?php endif; ?>
            </div>

            <button class="auth-btn" type="submit">
                Register
            </button>

        </form>

        <div class="auth-footer">
            Already have an account?
            <a href="index.php?page=login">Login</a>
        </div>

    </div>

</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>