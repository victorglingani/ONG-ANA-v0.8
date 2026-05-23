<nav>
    <a href="index.php" class="logo">
        <i class="fas fa-paw"></i> ANA
    </a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="sobre.php">Sobre Nós</a></li>
        <li><a href="adocao.php">Adoção</a></li>
        <li><a href="ajudar.php">Como Ajudar</a></li>
        <li><a href="contato.php">Contato</a></li>
        <?php if(isset($_SESSION['usuario_nome'])): ?>
            <li style="color: #0a3d91; font-weight: bold;"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></li>
        <?php endif; ?>
    </ul>
</nav>