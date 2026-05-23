<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Como Ajudar - ANA</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0a3d91;
            --secondary-blue: #154ea3;
            --accent-gold: #f1c40f;
            --light-bg: #f8fafc;
            --white: #ffffff;
            --text-dark: #333;
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-dark);
            padding-top: 80px;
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

        .help-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: var(--white);
            padding: 80px 5%;
            text-align: center;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%);
        }

        .help-header h1 { font-size: 3rem; margin-bottom: 15px; }

        .help-container {
            max-width: 1200px;
            margin: -50px auto 60px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .help-card {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: var(--transition);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s forwards;
        }

        .help-card:hover { transform: translateY(-10px); }

        .help-card i {
            font-size: 3.5rem;
            color: var(--primary-blue);
            margin-bottom: 20px;
        }

        .help-card h2 { margin-bottom: 15px; color: var(--primary-blue); }

        .pix-section {
            background: var(--white);
            max-width: 800px;
            margin: 40px auto;
            padding: 60px 40px;
            border-radius: 30px;
            border: 3px dashed var(--primary-blue);
            text-align: center;
            position: relative;
        }

        .pix-badge {
            background: var(--primary-blue);
            color: var(--white);
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
        }

        .pix-key-container {
            background: #f0f4f8;
            padding: 20px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin: 20px 0;
            cursor: pointer;
            transition: var(--transition);
        }

        .pix-key-container:hover { background: #e2e8f0; }

        .pix-key {
            font-family: 'Courier New', Courier, monospace;
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-blue);
        }

        .copy-hint { font-size: 0.8rem; color: #666; }

        footer {
            background: var(--primary-blue);
            color: var(--white);
            padding: 40px 10%;
            text-align: center;
        }

        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <header class="help-header">
        <h1>Sua ajuda salva vidas</h1>
        <p>Existem muitas formas de fazer a diferença na vida de um animal resgatado.</p>
    </header>

    <main class="help-container">
        <div class="help-card" style="animation-delay: 0.2s;">
            <i class="fas fa-box-open"></i>
            <h2>Doações Materiais</h2>
            <p>Aceitamos rações, mantas, produtos de limpeza e medicamentos dentro da validade em nossa sede social.</p>
        </div>

        <div class="help-card" style="animation-delay: 0.4s;">
            <i class="fas fa-hands-helping"></i>
            <h2>Seja Voluntário</h2>
            <p>Doe seu tempo! Precisamos de ajuda para passeios, banhos e organização de eventos de adoção.</p>
        </div>

        <div class="help-card" style="animation-delay: 0.6s;">
            <i class="fas fa-home"></i>
            <h2>Lar Temporário</h2>
            <p>Não pode adotar para sempre? Ofereça um lar temporário até que o animal encontre sua família definitiva.</p>
        </div>
    </main>

    <section class="pix-section">
        <div class="pix-badge"><i class="fas fa-bolt"></i> DOAÇÃO VIA PIX</div>
        <h2>Contribuição Instantânea</h2>
        <p>Todo valor arrecadado é destinado 100% para cirurgias de emergência e manutenção do abrigo.</p>
        
        <div class="pix-key-container" id="pixContainer">
            <span class="pix-key" id="pixKey">aliancanacionalanimal@gmail.com</span>
            <i class="far fa-copy"></i>
        </div>
        <p class="copy-hint">Clique acima para copiar a chave PIX</p>
    </section>

    <?php include 'footer.php'; ?>

    <script>
        document.getElementById('pixContainer').addEventListener('click', function() {
            const pixText = document.getElementById('pixKey').innerText;
            navigator.clipboard.writeText(pixText).then(() => {
                alert('Chave PIX copiada com sucesso!');
            });
        });

        const cards = document.querySelectorAll('.help-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.querySelector('i').style.transform = 'scale(1.2) rotate(5deg)';
                card.querySelector('i').style.transition = '0.3s';
            });
            card.addEventListener('mouseleave', () => {
                card.querySelector('i').style.transform = 'scale(1) rotate(0deg)';
            });
        });
    </script>
</body>
</html>