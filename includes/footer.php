</main>

<nav class="bottom-nav">

    <a href="index.php" class="<?= trim($isActive('index.php')) ?>">
        <span>⌂</span>
        Home
    </a>

    <a href="search.php" class="<?= trim($isActive('search.php')) ?>">
        <span>⌕</span>
        Search
    </a>

    <a href="rentals.php" class="<?= trim($isActive('rentals.php')) ?>">
        <span>▣</span>
        Rentals
    </a>

    <a href="login.php" class="<?= trim($isActive('login.php')) ?>">
        <span>♙</span>
        Profile
    </a>

</nav>

<script src="assets/js/app.js"></script>

</body>
</html>