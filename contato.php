<?php
session_start();

$mensagem_sucesso = "";
$mensagem_erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'contato') {
    $assunto = filter_input(INPUT_POST, 'assunto', FILTER_SANITIZE_SPECIAL_CHARS);
    $mensagem = filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_SPECIAL_CHARS);

    if (empty($assunto) || empty($mensagem)) {
        $mensagem_erro = "Por favor, preencha todos os campos do formulário de contato.";
    } else {
        $mensagem_sucesso = "Mensagem enviada com sucesso! Retornaremos em breve.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'login') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'];

    if (!$email || empty($senha)) {
        $mensagem_erro = "Por favor, insira um e-mail válido e preencha a senha.";
    } else {
        $partes = explode('@', $email);
        $_SESSION['usuario_nome'] = $partes[0];
        header("Location: contato.php");
        exit();
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: contato.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato & Comunidade - ANA</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0a3d91;
            --secondary-blue: #154ea3;
            --light-bg: #f0f4f8;
            --white: #ffffff;
            --text-dark: #333;
            --transition: all 0.3s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Open Sans', sans-serif;
            background: var(--light-bg);
            color: var(--text-dark);
            padding-top: 100px;
        }

        nav {
            background: var(--white);
            height: 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 5%;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo { font-size: 1.5rem; font-weight: bold; color: var(--primary-blue); text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .nav-links { display: flex; list-style: none; gap: 30px; }
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 600; transition: var(--transition); }
        .nav-links a:hover { color: var(--primary-blue); }

        .main-container {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 40px;
            padding: 20px;
        }

        .contact-box, .login-box {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: var(--transition);
        }

        h2 { color: var(--primary-blue); margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }

        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; }
        
        input, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e8ef;
            border-radius: 10px;
            font-family: inherit;
            transition: var(--transition);
        }

        input:focus, textarea:focus {
            border-color: var(--primary-blue);
            outline: none;
            box-shadow: 0 0 8px rgba(10, 61, 145, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: var(--primary-blue);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-submit:hover { background: var(--secondary-blue); transform: translateY(-2px); }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-weight: 600;
            text-align: center;
        }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .suggestions-section {
            grid-column: 1 / -1;
            background: #e7efff;
            padding: 40px;
            border-radius: 20px;
            margin-top: 20px;
            border: 2px solid var(--primary-blue);
        }

        .btn-logout {
            background-color: #e74c3c;
            color: var(--white);
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: bold;
            float: right;
            transition: var(--transition);
        }
        .btn-logout:hover { background-color: #c0392b; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 850px) {
            .main-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <div class="main-container">
        
        <?php if (!empty($mensagem_sucesso)): ?>
            <div style="grid-column: 1 / -1;" class="alert alert-success"><?php echo $mensagem_sucesso; ?></div>
        <?php endif; ?>

        <?php if (!empty($mensagem_erro)): ?>
            <div style="grid-column: 1 / -1;" class="alert alert-danger"><?php echo $mensagem_erro; ?></div>
        <?php endif; ?>

        <section class="contact-box">
            <h2><i class="fas fa-envelope-open-text"></i> Fale Conosco</h2>
            <p style="margin-bottom: 25px;">Dúvidas sobre adoção ou denúncias? Envie uma mensagem diretamente para nossa equipe.</p>
            
            <form method="POST" action="contato.php">
                <input type="hidden" name="action" value="contato">
                <div class="form-group">
                    <label>Assunto</label>
                    <input type="text" name="assunto" value="<?php echo isset($_POST['assunto']) && empty($mensagem_sucesso) ? htmlspecialchars($_POST['assunto']) : ''; ?>" placeholder="Ex: Quero adotar o Thor">
                </div>
                <div class="form-group">
                    <label>Mensagem</label>
                    <textarea name="mensagem" rows="5" placeholder="Escreva aqui sua mensagem..."><?php echo isset($_POST['mensagem']) && empty($mensagem_sucesso) ? htmlspecialchars($_POST['mensagem']) : ''; ?></textarea>
                </div>
                <button type="submit" class="btn-submit">Enviar Mensagem</button>
            </form>
        </section>

        <?php if (!isset($_SESSION['usuario_nome'])): ?>
            <section class="login-box" id="authBox">
                <h2><i class="fas fa-user-circle"></i> Área do Adotante</h2>
                <p style="margin-bottom: 25px;">Acesse para deixar sugestões ou acompanhar seus pedidos.</p>
                
                <form method="POST" action="contato.php">
                    <input type="hidden" name="action" value="login">
                    <div class="form-group">
                        <label>Usuário ou E-mail</label>
                        <input type="text" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" placeholder="seuusuario@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Senha</label>
                        <input type="password" name="senha" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn-submit">Entrar / Cadastrar</button>
                </form>
                <p style="text-align: center; margin-top: 15px; font-size: 0.8rem; color: #666;">
                    Ao entrar, você concorda com nossos termos de proteção animal.
                </p>
            </section>
        <?php else: ?>
            <section class="login-box">
                <h2><i class="fas fa-check-circle" style="color: #27ae60;"></i> Conectado</h2>
                <p style="margin-bottom: 20px;">Você está autenticado na Aliança Nacional Animal.</p>
                <p>Olá, <strong><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></strong>!</p>
                <br>
                <a href="contato.php?action=logout" class="btn-logout">Sair da Conta</a>
            </section>
        <?php endif; ?>

        <?php if (isset($_SESSION['usuario_nome'])): ?>
            <section class="suggestions-section" id="suggestionsArea">
                <h2><i class="fas fa-comment-dots"></i> Painel de Sugestões</h2>
                <p>Sua opinião é fundamental para melhorarmos nossos resgates. Deixe sua sugestão ou comentário abaixo:</p>
                <br>
                <form method="POST" action="contato.php">
                    <input type="hidden" name="action" value="sugestao">
                    <textarea rows="4" placeholder="O que você gostaria de ver na ANA?"></textarea>
                    <br><br>
                    <button type="button" class="btn-submit" style="width: auto; padding: 10px 30px;" onclick="alert('Obrigado pela sugestão!')">Publicar Comentário</button>
                </form>
            </section>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>