<?php require BASE_PATH . '/view/layout/header.php'; ?>
<div class="auth-container">

    <div class="auth-card">

        <h2>Create Account</h2>
        <p class="auth-subtitle">Join the Media Library </p>
        <?php

        $errors = $_SESSION['errors'] ?? [];
        $old = $_SESSION['old'] ?? [];
        $success = $_SESSION['success'] ?? null;

        unset($_SESSION['errors']);
        unset($_SESSION['old']);
        unset($_SESSION['success']);

        ?>

        <?php if (!empty($success)): ?>
            <div class="auth-success">
                <?= htmlspecialchars($success) ?>
                <a href="index.php?page=login">Login here</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="auth-group">
                <label>Name</label>

                <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>">


                <?php if (!empty($errors['name'])): ?>
                    <small style="color:red">
                        <?= htmlspecialchars($errors['name']) ?>
                    </small>
                <?php endif; ?>
            </div>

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

            <div class="auth-group">
                <label>Confirm Password</label>

                <input type="password" name="confirm_password">

                <?php if (!empty($errors['confirm_password'])): ?>
                    <small style="color:red">
                        <?= htmlspecialchars($errors['confirm_password']) ?>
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