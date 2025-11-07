<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Déconnexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div id="container">
        <div class="logout-content">
            <i class="fas fa-sign-out-alt"></i>
            <h1 id="logout">Déconnexion...</h1>
            <div>Veuillez patienter un petit moment</div>
        </div>
    </div>

    <script>
        document.body.onload = function() {
            setTimeout(() => {
                window.location = "/monProjet/home.php";
            }, 3000);
        }
    </script>
    
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #71849fff, #1d3557);
        color: #fff;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    #container {
        background: rgba(30, 58, 95, 0.9);
        backdrop-filter: blur(10px);
        padding: 20px 60px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        border: 1px solid #ffffffff;
    }

    .logout-content i {
        font-size: 40px;
        color: #4dabf7;
        margin-bottom: 20px;
    }

    #logout {
        font-size: 1.5rem;
        color: #4dabf7;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .logout-content div {
        font-size: 1.1rem;
        color: #cbd5e1;
    }

    .logout-content i {
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    </style>
</body>
</html>