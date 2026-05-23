<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoção - ANA</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0a3d91;
            --secondary-blue: #154ea3;
            --light-bg: #f4f7f9;
            --white: #ffffff;
            --text-dark: #333;
            --tag-green: #27ae60;
            --transition: all 0.3s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: var(--light-bg);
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

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-blue);
            text-decoration: none;
            display: flex;
            align-items: center; gap: 10px;
        }

        .nav-links { display: flex; list-style: none; gap: 30px; }
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 600; transition: var(--transition); }
        .nav-links a:hover { color: var(--primary-blue); }

        .page-header {
            text-align: center;
            padding: 40px 20px;
            background-color: var(--white);
            margin-bottom: 40px;
        }

        .page-header h1 {
            color: var(--primary-blue);
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .adoption-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            padding: 0 5% 80px 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .animal-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: var(--transition);
            opacity: 0;
            transform: translateY(20px);
        }

        .animal-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 25px rgba(10, 61, 145, 0.15);
        }

        .animal-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .animal-info {
            padding: 20px;
        }

        .animal-info h3 {
            color: var(--primary-blue);
            margin-bottom: 5px;
            font-size: 1.4rem;
        }

        .animal-meta {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
        }

        .status-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .tag {
            font-size: 0.75rem;
            background: #eef2f7;
            color: var(--primary-blue);
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
        }

        .btn-adopt {
            display: block;
            width: 100%;
            padding: 12px;
            background: var(--primary-blue);
            color: var(--white);
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: var(--transition);
        }

        .btn-adopt:hover {
            background: var(--secondary-blue);
        }

        footer {
            background: var(--primary-blue);
            color: var(--white);
            padding: 40px 10%;
            text-align: center;
            margin-top: 40px;
        }

        @keyframes fadeInCard {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <header class="page-header">
        <h1>Encontre seu novo melhor amigo</h1>
        <p>Todos os nossos animais são entregues com muito amor e prontos para um novo lar.</p>
    </header>

    <main class="adoption-grid" id="animalGrid"></main>

    <?php include 'footer.php'; ?>

    <script>
        const animais = [
            { nome: "Marcos", idade: "2 anos", tipo: "Cão", img: "https://i.pinimg.com/736x/e5/da/c2/e5dac266f20f26c5d948844804e3f538.jpg", tags: ["Vacinado", "Castrado", "Microchipado"] },
            { nome: "Ronaldinha", idade: "5 meses", tipo: "Gato", img: "https://i.pinimg.com/736x/82/92/d7/8292d7783cec70bd9e0671f9230eb1c0.jpg", tags: ["Vacinado", "Vermifugado"] },
            { nome: "Kanye West", idade: "4 anos", tipo: "Cão", img: "https://i.pinimg.com/736x/8f/b9/e8/8fb9e8048daa4d83787c18e9063771e0.jpg", tags: ["Vacinado", "Castrado"] },
            { nome: "Kanye East", idade: "1 ano", tipo: "Cão", img: "https://i.pinimg.com/736x/08/a1/f6/08a1f6b29176612bf647dc946bff5888.jpg", tags: ["Vacinada", "Microchipada"] },
            { nome: "Oliver", idade: "3 anos", tipo: "Gato", img: "https://i.pinimg.com/736x/0e/ee/9b/0eee9bfaf9217cacbc7aa387b6f07bb9.jpg", tags: ["Castrado", "Vacinado"] },
            { nome: "Pipoca", idade: "6 meses", tipo: "Cão", img: "https://i.pinimg.com/736x/d6/6f/ef/d66fefdb69f7d15da68a32dc573c92b7.jpg", tags: ["Vacinado"] },
            { nome: "Simba", idade: "2 anos", tipo: "Gato", img: "https://i.pinimg.com/736x/ca/b5/a1/cab5a1b3966e534f3c7e87f8972e82a2.jpg", tags: ["Castrado", "Microchipado"] },
            { nome: "Amora", idade: "2 anos", tipo: "Cão", img: "https://i.pinimg.com/1200x/83/0c/fa/830cfa446605f1eb81cedad3ce1310c2.jpg", tags: ["Castrada", "Vacinada"] },
            { nome: "Freud", idade: "1 ano", tipo: "Cão", img: "https://i.pinimg.com/736x/66/e3/d2/66e3d2fccd070d8778b12a087f2c438f.jpg", tags: ["Castrado", "Microchipado", "Vacinado"] },
            { nome: "Maya", idade: "1 mês", tipo: "Gato", img: "https://i.pinimg.com/736x/2a/b8/df/2ab8df84937a81e2da2e30342797a96b.jpg", tags: ["Vacinada", "Castrada"] },
            { nome: "Tobey (Não é o Maguire)", idade: "7 anos", tipo: "Cão", img: "https://i.pinimg.com/736x/57/76/df/5776df8e8c5e231e226423ebeb2cd8fb.jpg", tags: ["Vacinado", "Castrado"] },
            { nome: "Gargaroth, A atormentadora dos sete reinos", idade: "desconhecido", tipo: "Gato?", img: "https://imgs.search.brave.com/IlieHuJQl4SYDf2npOBuWXmpRJlT9pjnB_s3L7RVvPw/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9paDEu/cmVkYnViYmxlLm5l/dC9pbWFnZS41NzYx/MTA1MjQzLjA0NzUv/cmFmLDM2MHgzNjAs/MDc1LHQsZmFmYWZh/OmNhNDQzZjQ3ODYu/anBn", tags: ["Maestria em Magia", "Ocultismo"] },
            { nome: "Enzo", idade: "2 anos", tipo: "Cão", img: "https://i.pinimg.com/1200x/64/c4/dc/64c4dc015380d12377c7c6f7e021ad82.jpg", tags: ["Vacinado", "Castrado"] },
            { nome: "Jade", idade: "3 anos", tipo: "Gato", img: "https://i.pinimg.com/736x/ee/9b/8f/ee9b8f678509cd886f8e2e757e365620.jpg", tags: ["Microchipada", "Castrada"] },
            { nome: "Pingo", idade: "1 mês", tipo: "Cão", img: "https://i.pinimg.com/736x/0d/06/2c/0d062c95c97737225cf7dbf61f9fcb25.jpg", tags: ["Vacinado"] },
            { nome: "Zeca", idade: "6 anos", tipo: "Cão", img: "https://i.pinimg.com/736x/d5/5f/42/d55f42c1edee2c7f60b803a51f0f17df.jpg", tags: ["Castrado", "Vacinado"] },
            { nome: "Mimi", idade: "2 anos", tipo: "Gato", img: "https://i.pinimg.com/736x/b1/70/a4/b170a4c25b928ff9ebac7e652edb4bff.jpg", tags: ["Vacinada", "Castrada"] },
            { nome: "Rogerinho", idade: "5 meses", tipo: "Cão", img: "https://i.pinimg.com/736x/e1/db/a7/e1dba75d216e0b8c0704c70ab0a4bb76.jpg", tags: ["Vacinado", "Vermifugado"] }
        ];

        const grid = document.getElementById('animalGrid');

        animais.forEach((animal, index) => {
            const card = document.createElement('div');
            card.className = 'animal-card';
            card.style.animation = `fadeInCard 0.6s forwards ${index * 0.1}s`;

            card.innerHTML = `
                <img src="${animal.img}" alt="${animal.nome}" class="animal-img">
                <div class="animal-info">
                    <h3>${animal.nome}</h3>
                    <div class="animal-meta">
                        <span><i class="fas fa-calendar-alt"></i> ${animal.idade}</span>
                        <span><i class="fas fa-paw"></i> ${animal.tipo}</span>
                    </div>
                    <div class="status-tags">
                        ${animal.tags.map(tag => `<span class="tag">${tag}</span>`).join('')}
                    </div>
                    <a href="contato.php" class="btn-adopt">Quero adotar</a>
                </div>
            `;
            grid.appendChild(card);
        });
    </script>
</body>
</html>