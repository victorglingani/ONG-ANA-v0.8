<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANA - Aliança Nacional Animal</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0a3d91;
            --secondary-blue: #154ea3;
            --light-blue: #eef2f7;
            --white: #ffffff;
            --text-dark: #333;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3 {
            font-family: 'Montserrat', sans-serif;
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

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-blue);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
            transition: var(--transition);
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--primary-blue);
            transition: var(--transition);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: var(--primary-blue);
        }

        .hero {
            height: 100vh;
            background: linear-gradient(rgba(10, 61, 145, 0.7), rgba(10, 61, 145, 0.7)), 
                        url('https://images.unsplash.com/photo-1450778869180-41d0601e046e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: var(--white);
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s forwards 0.5s;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s forwards 0.8s;
        }

        .btn-cta {
            padding: 15px 35px;
            background-color: var(--white);
            color: var(--primary-blue);
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: var(--transition);
            opacity: 0;
            animation: fadeInUp 1s forwards 1.1s;
        }

        .btn-cta:hover {
            transform: scale(1.05);
            background-color: var(--light-blue);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .features {
            padding: 100px 10%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            background: var(--light-blue);
        }

        .feature-card {
            background: var(--white);
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(10, 61, 145, 0.1);
        }

        .feature-card i {
            font-size: 3rem;
            color: var(--primary-blue);
            margin-bottom: 20px;
        }

        footer {
            background: var(--primary-blue);
            color: var(--white);
            padding: 50px 10%;
            text-align: center;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hero h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <header class="hero">
        <h1>Aliança Nacional Animal</h1>
        <p>Unindo forças para proteger, cuidar e encontrar lares cheios de amor para quem mais precisa.</p>
        <a href="adocao.php" class="btn-cta">Conheça nossos amigos</a>
    </header>

    <section class="features">
        <div class="feature-card" onclick="window.location.href='adocao.php'">
            <i class="fas fa-heart"></i>
            <h3>Adote</h3>
            <p>Centenas de animais esperam por uma segunda chance. Encontre seu melhor amigo hoje.</p>
        </div>
        <div class="feature-card" onclick="window.location.href='ajudar.php'">
            <i class="fas fa-hand-holding-heart"></i>
            <h3>Doe</h3>
            <p>Sua contribuição ajuda em tratamentos médicos, alimentação e abrigo de qualidade.</p>
        </div>
        <div class="feature-card" onclick="window.location.href='sobre.php'">
            <i class="fas fa-shield-dog"></i>
            <h3>Proteja</h3>
            <p>Lutamos contra o abandonment e maus-tratos através de educação e resgates ativos.</p>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script>
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.style.height = '70px';
                nav.style.background = 'rgba(255, 255, 255, 0.95)';
            } else {
                nav.style.height = '80px';
                nav.style.background = '#ffffff';
            }
        });

        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature-card').forEach(card => {
            card.style.opacity = "0";
            card.style.transform = "translateY(30px)";
            card.style.transition = "all 0.6s ease-out";
            observer.observe(card);
        });
    </script>
</body>
</html>