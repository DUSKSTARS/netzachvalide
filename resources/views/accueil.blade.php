<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>AMAGROUP - Accueil</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f9f9f9;
        }

        header {
            background-color: #18df32ff;
            color: white;
            padding: 15px 0;
            text-align: center;
        }

        nav {
            background-color: rgb(236, 94, 125);
            padding: 10px 0;
            text-align: center;
        }

        nav a {
            color: black;
            text-decoration: none;
            margin: 0 20px;
            font-weight: bold;
            font-size: 16px;
        }

        nav a:hover {
            color: white;
        }

        .hero {
            background-image: url("{{ asset('img/super.jpg') }}");
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
            font-size: 36px;
            font-weight: bold;
        }

        .content {
            padding: 40px 100px;
            text-align: center;
        }

        .content h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .content p {
            font-size: 18px;
            color: #555;
            line-height: 1.6;
        }

        /* SECTION PRODUITS */
        .produits {
            padding: 50px 100px;
            background-color: #fff;
            text-align: center;
        }

        .produits h2 {
            color: #333;
            margin-bottom: 30px;
        }

        .produits-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
        }

        .produit {
            background-color: #f3f3f3;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 300px;
            transition: transform 0.3s ease;
        }

        .produit:hover {
            transform: translateY(-5px);
        }

        .produit img {
            width: 100%;
            height: 200px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            object-fit: cover;
        }

        .produit h3 {
            margin: 15px 0 10px;
            color: #333;
        }

        .produit p {
            color: #555;
            font-size: 15px;
            padding: 0 10px 15px;
        }

        /* SECTION CONTACT */
        .contact {
            background-color: #f7f7f7;
            padding: 50px 100px;
            text-align: center;
        }

        .contact h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .contact p {
            font-size: 18px;
            color: #555;
        }

        .contact-info {
            margin-top: 30px;
            font-size: 16px;
            line-height: 1.8;
        }

        footer {
            background-color: rgb(236, 94, 125);
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Bienvenue chez AMAGROUP</h1>
        <p>Votre supermarché de confiance</p>
    </header>

    <nav>
        <a href="#">Accueil</a>
        <a href="#produits">Produits</a>
        <a href="#apropos">À propos</a>
        <a href="#contact">Contact</a>
    </nav>

    <div class="hero">
        Bienvenue dans l’univers AMAGROUP
    </div>

    <div class="content" id="apropos">
        <h2>Nos Valeurs</h2>
        <p>
            Chez <strong>AMAGROUP</strong>, nous croyons en la qualité, la proximité et la satisfaction de nos clients.
            Découvrez des produits frais, des offres exclusives et un service client toujours à votre écoute.
        </p>

        <h2>Pourquoi choisir AMAGROUP ?</h2>
        <p>
            ✔️ Des prix compétitifs <br>
            ✔️ Des produits de qualité <br>
            ✔️ Un personnel chaleureux <br>
            ✔️ Un environnement propre et sécurisé
        </p>
    </div>

    <!-- SECTION PRODUITS -->
    <section class="produits" id="produits">
        <h2>Nos Produits</h2>
        <div class="produits-container">
            <div class="produit">
                <img src="{{ asset('img/super2.png') }}" alt="Produit 1">
                <h3>Produits Alimentaires</h3>
                <p>Des produits frais et de qualité pour tous vos besoins quotidiens.</p>
            </div>
            <div class="produit">
                <img src="{{ asset('img/super3.jpg') }}" alt="Produit 2">
                <h3>Boissons et Rafraîchissements</h3>
                <p>Un large choix de boissons pour accompagner tous vos repas.</p>
            </div>
            <div class="produit">
                <img src="{{ asset('img/super1.jpg') }}" alt="Produit 3">
                <h3>Produits d’Entretien</h3>
                <p>Tout pour un environnement propre et sain au quotidien.</p>
            </div>
        </div>
    </section>

    <!-- SECTION CONTACT -->
    <section class="contact" id="contact">
        <h2>Contactez-nous</h2>
        <p>Nous sommes à votre disposition pour toute question ou suggestion.</p>

        <div class="contact-info">
            📍 Adresse : Calavi, Bénin<br>
            ☎️ Téléphone : +229 61 00 00 00<br>
            ✉️ Email : contact@amagroup.com<br>
            🕐 Heures d’ouverture : Lundi - Samedi, 8h à 20h
        </div>
    </section>

    <footer>
        &copy; 2025 AMAGROUP — Tous droits réservés.
    </footer>

</body>
</html>
