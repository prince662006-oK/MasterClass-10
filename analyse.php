<?php
session_start();

// Si aucune donnée n'a été saisie, on initialise un tableau vide
$stats = isset($_SESSION['stats_mots']) ? $_SESSION['stats_mots'] : [];

// Préparation des données pour le graphique JavaScript
$labels = array_keys($stats);
$valeurs = array_values($stats);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expertise DataSET - Analyse Graphique</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .analysis-card {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 800px;
            text-align: center;
        }

        h2 { color: #2d3436; margin-bottom: 10px; font-size: 28px; }
        h2 span { color: #6c5ce7; }
        .subtitle { color: #636e72; margin-bottom: 30px; font-size: 15px; }

        .chart-container {
            position: relative;
            margin: auto;
            height: 40vh;
            width: 100%;
        }

        .btn-back {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            background: #6c5ce7;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-back:hover { background: #a29bfe; transform: scale(1.05); }

        .no-data { color: #fab1a0; font-weight: bold; margin: 20px; }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>

    <div class="analysis-card">
        <h2>Analyse <span>DataSET</span></h2>
        <p class="subtitle">Visualisation de la fréquence des données nettoyées</p>

        <?php if (empty($stats)): ?>
            <p class="no-data">⚠️ Aucune donnée à analyser pour le moment. Retournez au nettoyage !</p>
        <?php else: ?>
            <div class="chart-container">
                <canvas id="myChart"></canvas>
            </div>
        <?php endif; ?>

        <a href="netoyage.php" class="btn-back">⬅️ Retour au Nettoyage</a>
    </div>

    <script>
        // On récupère les étiquettes (mots) et les valeurs (nombres) depuis PHP
        const ctx = document.getElementById('myChart').getContext('2d');
        const labelsMots = <?php echo json_encode($labels); ?>;
        const donneesMots = <?php echo json_encode($valeurs); ?>;

        new Chart(ctx, {
            type: 'bar', // Tu peux changer 'bar' en 'pie' (camembert) ou 'line' (ligne)
            data: {
                labels: labelsMots,
                datasets: [{
                    label: 'Nombre d\'occurrences',
                    data: donneesMots,
                    backgroundColor: [
                        'rgba(108, 92, 231, 0.7)',
                        'rgba(0, 184, 148, 0.7)',
                        'rgba(255, 118, 117, 0.7)',
                        'rgba(253, 203, 110, 0.7)',
                        'rgba(9, 132, 227, 0.7)'
                    ],
                    borderColor: '#6c5ce7',
                    borderWidth: 2,
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 } // Pour n'avoir que des nombres entiers (1, 2, 3...)
                    }
                },
                plugins: {
                    legend: { display: false } // On cache la légende pour plus de clarté
                }
            }
        });
    </script>
</body>
</html>