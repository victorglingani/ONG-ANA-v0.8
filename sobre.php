<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nós - ANA</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0a3d91;
            --secondary-blue: #154ea3;
            --light-blue: #eef2f7;
            --white: #ffffff;
            --text-dark: #333;
            --transition: all 0.4s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Open Sans', sans-serif;
            color: var(--text-dark);
            line-height: 1.8;
            overflow-x: hidden;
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

        .about-hero {
            background: linear-gradient(rgba(10, 61, 145, 0.8), rgba(10, 61, 145, 0.8)), 
                        url('https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-attachment: fixed;
            height: 400px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--white);
            text-align: center;
            margin-top: 80px;
        }

        .about-hero h1 { font-size: 3rem; font-family: 'Montserrat', sans-serif; }

        .section { padding: 80px 10%; }
        
        .history-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .history-text h2 { color: var(--primary-blue); margin-bottom: 20px; font-size: 2.2rem; }
        
        .history-img img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 20px 20px 0 var(--primary-blue);
        }

        .rescue-process {
            background-color: var(--light-blue);
            text-align: center;
        }

        .steps-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .step-card {
            padding: 30px;
            background: var(--white);
            border-radius: 15px;
            transition: var(--transition);
        }

        .step-card:hover { transform: scale(1.05); }

        .step-number {
            width: 50px;
            height: 50px;
            background: var(--primary-blue);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .mvv-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 40px;
        }

        .mvv-item {
            flex: 1;
            min-width: 280px;
            text-align: center;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .mvv-item i { font-size: 2.5rem; color: var(--primary-blue); margin-bottom: 15px; }

        footer {
            background: var(--primary-blue);
            color: var(--white);
            padding: 40px 10%;
            text-align: center;
        }

        .reveal { opacity: 0; transform: translateY(30px); transition: 1s all ease; }
        .reveal.active { opacity: 1; transform: translateY(0); }

        @media (max-width: 768px) {
            .history-grid { grid-template-columns: 1fr; }
            .about-hero h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <section class="about-hero">
        <div class="reveal active">
            <h1>Nossa Jornada por Eles</h1>
            <p>Conheça a história e o coração da Aliança Nacional Animal</p>
        </div>
    </section>

    <section class="section history-grid">
        <div class="history-text reveal">
            <h2>Nossa História</h2>
            <p>A ANA nasceu em 2018, em uma pequena garagem, fruto do sonho de três amigos que não podiam mais fechar os olhos para o abandono nas ruas. O que começou com o resgate de apenas dois cães debilitados, transformou-se em uma aliança nacional que hoje conta com mais de 50 voluntários ativos.</p>
            <p>Acreditamos que todo animal merece respeito, cuidado e, acima de tudo, um lar onde seja tratado como parte da família.</p>
        </div>
        <div class="history-img reveal">
            <img src="https://images.unsplash.com/photo-1551730459-92db2a308d6a?auto=format&fit=crop&w=800&q=80" alt="Voluntário com animal">
        </div>
    </section>

    <section class="section rescue-process">
        <h2 class="reveal">Como realizamos os resgates</h2>
        <div class="steps-container">
            <div class="step-card reveal">
                <div class="step-number">1</div>
                <h3>Triagem</h3>
                <p>Recebemos denúncias via central e avaliamos a urgência e gravidade do caso.</p>
            </div>
            <div class="step-card reveal">
                <div class="step-number">2</div>
                <h3>Resgate</h3>
                <p>Nossa equipe técnica vai ao local com equipamentos seguros para o transporte.</p>
            </div>
            <div class="step-card reveal">
                <div class="step-number">3</div>
                <h3>Clínica</h3>
                <p>Todos passam por consulta, exames e iniciam o protocolo de vacinação e castração.</p>
            </div>
            <div class="step-card reveal">
                <div class="step-number">4</div>
                <h3>Reabilitação</h3>
                <p>O animal recebe carinho e socialização até estar pronto para um novo lar.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="mvv-container reveal">
            <div class="mvv-item">
                <i class="fas fa-bullseye"></i>
                <h3>Missão</h3>
                <p>Erradicar o abandono animal através do resgate consciente e educação da sociedade.</p>
            </div>
            <div class="mvv-item">
                <i class="fas fa-eye"></i>
                <h3>Visão</h3>
                <p>Ser a maior rede de proteção animal do país até 2030, com sede em todos os estados.</p>
            </div>
            <div class="mvv-item">
                <i class="fas fa-star"></i>
                <h3>Valores</h3>
                <p>Transparência, empatia radical, responsabilidade técnica e amor incondicional.</p>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script>
        function reveal() {
            var reveals = document.querySelectorAll(".reveal");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                var elementVisible = 150;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                }
            }
        }

        window.addEventListener("scroll", reveal);
        reveal();
    </script>
</body>
</html>