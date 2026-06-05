<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'EduPlatform') ?> | EduPlatform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/main.css">
    <?php if (isset($extraCss)): foreach($extraCss as $css): ?>
    <link rel="stylesheet" href="<?= $css ?>">
    <?php endforeach; endif; ?>
</head>
<body data-theme="light">

<?php
$user = \App\Core\Auth::user();
$isAdmin   = \App\Core\Auth::isAdmin();
$isTeacher = \App\Core\Auth::isTeacher();
?>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-container">
        <a href="/" class="nav-logo">
            <span class="logo-icon"><i class="fas fa-graduation-cap"></i></span>
            <span class="logo-text">Edu<strong>Platform</strong></span>
        </a>

        <div class="nav-links">
            <a href="/" class="nav-link <?= ($_SERVER['REQUEST_URI'] === '/' ? 'active' : '') ?>">Accueil</a>
            <a href="/courses" class="nav-link">Formations</a>
            <?php if ($user): ?>
                <?php if ($isAdmin): ?>
                    <a href="/admin" class="nav-link">Admin</a>
                <?php elseif ($isTeacher): ?>
                    <a href="/teacher" class="nav-link">Espace Formateur</a>
                <?php else: ?>
                    <a href="/student" class="nav-link">Mon Espace</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="nav-actions">
            <button class="btn-icon theme-toggle" title="Mode sombre">
                <i class="fas fa-moon"></i>
            </button>
            <?php if ($user): ?>
                <div class="user-menu">
                    <button class="user-avatar-btn">
                        <?php if ($user['avatar']): ?>
                            <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar">
                        <?php else: ?>
                            <div class="avatar-initials"><?= strtoupper(substr($user['first_name'],0,1).substr($user['last_name'],0,1)) ?></div>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($user['first_name']) ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= $isAdmin ? '/admin' : ($isTeacher ? '/teacher' : '/student') ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                        <a href="/auth/logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="/auth/login" class="btn btn-outline">Connexion</a>
                <a href="/auth/register" class="btn btn-primary">S'inscrire</a>
            <?php endif; ?>
        </div>

        <button class="mobile-menu-btn"><i class="fas fa-bars"></i></button>
    </div>
</nav>

<!-- Flash Messages -->
<?php foreach (['success', 'error', 'info', 'warning'] as $type): ?>
    <?php $msg = \App\Core\Session::flash($type); if ($msg): ?>
    <div class="alert alert-<?= $type ?>">
        <i class="fas fa-<?= $type === 'success' ? 'check-circle' : ($type === 'error' ? 'exclamation-circle' : 'info-circle') ?>"></i>
        <span><?= htmlspecialchars($msg) ?></span>
        <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
    <?php endif; ?>
<?php endforeach; ?>

<!-- Main Content -->
<main>
    <?= $content ?>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand">
            <div class="nav-logo">
                <span class="logo-icon"><i class="fas fa-graduation-cap"></i></span>
                <span class="logo-text">Edu<strong>Platform</strong></span>
            </div>
            <p>La plateforme d'apprentissage en ligne pour les passionnés d'informatique.</p>
        </div>
        <div class="footer-links">
            <h4>Formations</h4>
            <a href="/courses?category=developpement-web">Développement Web</a>
            <a href="/courses?category=javascript">JavaScript</a>
            <a href="/courses?category=php">PHP</a>
            <a href="/courses?category=intelligence-artificielle">IA</a>
        </div>
        <div class="footer-links">
            <h4>Plateforme</h4>
            <a href="/auth/register">S'inscrire gratuitement</a>
            <a href="/auth/login">Se connecter</a>
            <a href="/courses">Catalogue</a>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> EduPlatform. Tous droits réservés.</p>
    </div>
</footer>

<script src="/assets/js/main.js"></script>
</body>
</html>
