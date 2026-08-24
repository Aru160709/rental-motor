<?php
$pageTitle = $pageTitle ?? 'MotoRent Indonesia';
$currentPage = basename($_SERVER['PHP_SELF']);
$isActive = function ($files) use ($currentPage) {
    return in_array($currentPage, (array) $files) ? ' active' : '';
};
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $pageTitle ?> - MotoRent Indonesia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php if (!empty($showSplash)): ?>
<div class="splash-screen" id="splash">
    <div class="splash-mark">
        <svg viewBox="0 0 48 48" width="40" height="40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="12" cy="34" r="6" stroke="white" stroke-width="3"/>
            <circle cx="36" cy="34" r="6" stroke="white" stroke-width="3"/>
            <path d="M12 34 L20 20 L28 20 L36 34 M20 20 L16 12 H24 M28 20 L32 14"
                  stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    <h1 class="splash-title">Moto<b>Rent</b> Indonesia</h1>
    <p class="splash-tagline">Explore Indonesia on Two Wheels</p>
    <div class="splash-loader"><span></span><span></span><span></span></div>
</div>
<?php endif; ?>

<header class="topbar">

    <a href="index.php" class="brand">
        <span class="brand-mark">M</span>

        <span>
            MotoRent <b>Indonesia</b>
        </span>
    </a>

    <nav class="desktop-nav">

        <a href="index.php" class="<?= trim($isActive('index.php')) ?>">Home</a>

        <a href="search.php" class="<?= trim($isActive('search.php')) ?>">
            Search
        </a>

        <a href="rentals.php" class="<?= trim($isActive('rentals.php')) ?>">
            My Rentals
        </a>

        <a href="login.php" class="<?= trim($isActive('login.php')) ?>">
            Profile
        </a>

    </nav>

    <button class="menu-btn">
        ☰
    </button>

</header>

<main>