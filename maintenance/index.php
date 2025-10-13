<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance | Netzach - AMA GROUP</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0f7fa, #80deea); /* Dégradé de couleurs claires */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333; /* Couleur sombre pour le texte */
            text-align: center;
        }

        .container {
            max-width: 600px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.9); /* Fond blanc légèrement transparent */
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); /* Ombre subtile */
        }

        .logo {
            font-size: 60px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .logo span {
            display: block;
        }

        .logo .group {
            color: #ff9800; /* Orange pour AMA GROUP */
        }

        .logo .netzach {
            color: #009688; /* Teal pour Netzach */
        }

        .message {
            margin: 30px 0;
            font-size: 24px;
            font-weight: 300;
            color: #555; /* Texte légèrement plus sombre */
        }

        .loader {
            margin: 40px auto;
            width: 60px;
            height: 60px;
            border: 6px solid rgba(0, 0, 0, 0.1);
            border-top: 6px solid #ff9800; /* Orange pour l'animation */
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .info {
            font-size: 16px;
            color: #777; /* Couleur plus claire pour les infos */
            margin-top: 30px;
        }

        footer {
            margin-top: 50px;
            font-size: 14px;
            color: #888;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .logo {
                font-size: 40px;
            }

            .message {
                font-size: 18px;
            }

            .info {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="logo">
            <span class="group">AMA GROUP</span>
            <span class="netzach">Netzach</span>
        </div>

        <div class="message">
            Votre application sera bientôt prête pour une gestion plus optimale de votre entreprise.
        </div>

        <div class="loader"></div>

        <div class="info">
            Contact : +229 96959451<br>
            Siège : Abomey-Calavi - Tokan
        </div>

        <footer>
            &copy; 2024 AMA GROUP - Netzach. Tous droits réservés.
        </footer>
    </div>

    <script>
        // Tableau contenant les différents messages à alterner
        let messages = [
            'Votre application sera bientôt prête pour une gestion plus optimale de votre entreprise.',
            'Merci de patienter, nous serons bientôt prêts !'
        ];

        let index = 0;

        // Changer le message toutes les 6 secondes
        setInterval(function() {
            document.querySelector('.message').textContent = messages[index];
            index = (index + 1) % messages.length;
        }, 6000); // Change toutes les 6 secondes
    </script>

</body>
</html>
