<?php
$errorMessage = $errorMessage ?? '';
$successMessage = $successMessage ?? '';
?>
<main class="login-page">
    <section class="login-panel">
        <div class="login-brand">
            <img src="<?= BASE_URL ?>/assets/images/chat.png" alt="<?= APP_NAME ?>" width="72" height="57">
            <h1>Accedi alla chat</h1>
        </div>

        <?php if ($errorMessage !== ''): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($successMessage !== ''): ?>
            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars($loginAction ?? 'index.php?page=access', ENT_QUOTES, 'UTF-8') ?>" novalidate>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="myUser" name="myUser" placeholder="Username" required>
                <label for="myUser">Username</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="myPassword" name="myPassword" placeholder="Password" required>
                <label for="myPassword">Password</label>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                <label class="form-check-label" for="remember">Ricordami</label>
            </div>

            <button type="submit" class="btn btn-primary w-100" name="login" value="1">Accedi</button>
        </form>

        <p class="login-register">
            Non hai un account? <a href="index.php?page=register">Registrati</a>
        </p>
    </section>
</main>
