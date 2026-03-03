<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? \App\Helpers\e($pageTitle) . ' – HomeyHub' : 'HomeyHub' ?></title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/home.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="<?= isset($isHomePage) && $isHomePage ? 'page-home' : '' ?>">
    <header class="site-header <?= isset($isHomePage) && $isHomePage ? 'navbar-transparent' : '' ?>" id="site-header">
        <div class="header-inner">
            <a href="/" class="logo">HomeyHub</a>
            <nav class="nav-main">
                <a href="/search">Annonces</a>
                <a href="/search">Universités</a>
                <a href="#how-it-works">Comment ça marche</a>
                <?php $user = \App\Helpers\auth_user(); if ($user): ?>
                    <a href="/dashboard">Dashboard</a>
                    <form action="/logout" method="post" class="form-inline">
                        <button type="submit" class="btn btn-ghost">Déconnexion</button>
                    </form>
                <?php else: ?>
                    <a href="/login">Connexion</a>
                    <a href="/register" class="btn btn-primary">S'inscrire</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="main-content <?= isset($isHomePage) && $isHomePage ? 'main-content--home' : '' ?>">
        <?= $__content__ ?? '' ?>
    </main>
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <a href="/" class="logo">HomeyHub</a>
                <p>Logement étudiant et colocation intelligente</p>
            </div>
            <nav class="footer-links">
                <a href="/search">Annonces</a>
                <a href="/search">Universités</a>
                <a href="#how-it-works">Comment ça marche</a>
                <a href="/login">Connexion</a>
            </nav>
            <div class="footer-legal">
                <p>© <?= date('Y') ?> HomeyHub. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
    <script src="/js/app.js"></script>
    <?php if (isset($isHomePage) && $isHomePage): ?><script src="/js/home.js"></script><?php endif; ?>
</body>
</html>
