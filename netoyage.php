<?php
session_start(); // Nécessaire pour l'analyse plus tard

// 1. Initialisation des variables pour éviter l'erreur "Undefined variable"
$final = "";
$brut = "";

// 2. Traitement des données uniquement si le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brut = $_POST['donnee_sale'];
    
    // Nettoyage 
    $etape1 = stripslashes($brut); 
    $etape2 = preg_replace('/[^a-zA-Z0-9 ]/u', '', $etape1); 
    $etape3 = trim($etape2);
    $etape4 = strtolower($etape3);
    $final = ucfirst($etape4);

    // Stockage pour l'analyse 
    if (!empty($final)) {
        if (!isset($_SESSION['stats_mots'])) {
            $_SESSION['stats_mots'] = [];
        }
        if (isset($_SESSION['stats_mots'][$final])) {
            $_SESSION['stats_mots'][$final]++;
        } else {
            $_SESSION['stats_mots'][$final] = 1;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MasterClass DataSET - Le Nettoyeur Magique</title>
    <style>
        /* --- Styles Généraux --- */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }

        .master-card {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            text-align: center;
            width: 90%;
            max-width: 500px;
            position: relative;
        }

        .badge {
            position: absolute; top: -15px; right: 20px;
            background: #ff6b6b; color: white; padding: 5px 15px;
            border-radius: 20px; font-size: 12px; font-weight: bold;
            box-shadow: 0 5px 10px rgba(255,107,107,0.3);
        }

        h2 { font-size: 28px; margin-bottom: 10px; color: #2d3436; }
        h2 span { color: #6c5ce7; }
        .subtitle { color: #636e72; font-size: 14px; margin-bottom: 30px; }

        input[type="text"] {
            width: 100%; padding: 15px 20px; border: 2px solid #f1f2f6;
            border-radius: 15px; margin-bottom: 20px; outline: none;
            transition: 0.3s; font-weight: 500;
        }

        input[type="text"]:focus { border-color: #6c5ce7; box-shadow: 0 0 10px rgba(108,92,231,0.1); }

        button {
            width: 100%; padding: 15px; background: #6c5ce7; color: white;
            border: none; border-radius: 15px; font-weight: bold;
            cursor: pointer; transition: 0.3s; font-size: 16px;
        }

        button:hover { background: #a29bfe; transform: translateY(-2px); }

        .result-container {
            margin-top: 30px; padding: 20px; background: #f9f9ff;
            border-radius: 20px; border-left: 5px solid #00b894;
            animation: slideUp 0.4s ease-out;
        }

        .result-final { font-size: 32px; color: #00b894; font-weight: 800; display: block; margin-top: 5px; }
        .old-data { font-size: 12px; color: #b2bec3; text-decoration: line-through; }

        /* Style du bouton lien vers l'analyse */
        .btn-analyse {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #00b894;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-analyse:hover { background-color: #00947a; }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>

    <div class="master-card">
        <div class="badge">PROJET DATASET</div>
        <h2>Nettoyeur <span>Magique</span></h2>
        <p class="subtitle">Éliminez le "bruit" et les erreurs de vos données brutes.</p>
        
        <form method="POST">
            <input type="text" name="donnee_sale" placeholder="Entrez une donnée sale..." required autocomplete="off">
            <button type="submit">✨ EXÉCUTER LE NETTOYAGE</button>
        </form>

        <?php if ($final !== ""): ?>
            <div class="result-container">
                <span class="old-data">Source brute: <?php echo htmlspecialchars($brut); ?></span>
                <span class="result-final"><?php echo $final; ?></span>
                
                <a href="analyse.php" class="btn-analyse">📊 Voir l'Analyse (Étape 3) →</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>