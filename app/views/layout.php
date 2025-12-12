  <?php
            $isHome = (isset($_GET['url']) && ($_GET['url'] === 'home' || $_GET['url'] === '')) || (isset($title) && strtolower($title) === 'accueil');
            if (!$isHome) {
            ?>
            <div class="header-actions">
                <?php if (isset($_SESSION['user'])): ?>
                    <span style="color: var(--blue-100); margin-right: 1rem;">
                        <?php
                        $user = $_SESSION['user'];
                        $userName = isset($user['name']) ? $user['name'] : (isset($user['email']) ? $user['email'] : 'Utilisateur');
                        $userRole = isset($user['role']) ? $user['role'] : '';
                        echo htmlspecialchars($userName) . ($userRole ? ' (' . htmlspecialchars($userRole) . ')' : '');
                        ?>
                    </span>
                    <a href="index.php?action=logout" class="btn btn-outline">Déconnexion</a>
                <?php else: ?>
                    <a href="index.php?action=login" class="btn btn-outline">Connexion</a>
                    <a href="index.php?action=register" class="btn btn-blue">S'inscrire</a>
                <?php endif; ?>
            </div>
            <?php } ?>
        </div>
    </header>

    <main>
        <?php echo $content; ?>
    </main>

    <footer id="contact">
        <div class="container">
            <div class="footer-bottom">
                <p>© 2024 TechFlow Solidarité. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        <?php include __DIR__ . '/../../public/assets/js/app.js'; ?>
    </script>
</body>
</html>