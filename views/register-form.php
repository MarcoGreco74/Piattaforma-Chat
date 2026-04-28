<?php
$errorMessage = $errorMessage ?? '';
$old = $old ?? [];
?>
<main class="register-page">
    <section class="register-panel">
        <div class="register-brand">
            <img src="<?= BASE_URL ?>/assets/images/chat.png" alt="<?= APP_NAME ?>" width="72" height="57">
            <h1>Registrati nella chat</h1>
        </div>

        <?php if ($errorMessage !== ''): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars($registerAction ?? 'index.php?page=register', ENT_QUOTES, 'UTF-8') ?>" novalidate>
            
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome" value="<?= htmlspecialchars($old['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                <label for="nome">Nome</label>
            </div>

            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="cognome" name="cognome" placeholder="Cognome" value="<?= htmlspecialchars($old['cognome'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                <label for="cognome">Cognome</label>
            </div>
        
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="myUser" name="myUser" placeholder="Username" value="<?= htmlspecialchars($old['myUser'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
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

            <button type="submit" class="btn btn-primary w-100" name="register" value="1">Registrati</button>
        </form>

        <p class="login-register">
            Vai al login <a href="index.php?page=access">Login</a>
        </p>
    </section>
</main>
