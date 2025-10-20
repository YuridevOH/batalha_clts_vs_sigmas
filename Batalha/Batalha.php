<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Batalha</title>
    <style>
        body {
            background-color: #2c2c2c;
            color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        .container {
            width: 80%;
            max-width: 1000px;
            margin: auto;
            padding: 20px;
            background-color: #333;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        h2 {
            color: #e63946;
            margin: 20px 0;
            font-size: 2rem;
            border-bottom: 2px solid #f5f5f5;
            padding-bottom: 10px;
        }
        .battle-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .battle-images {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin: 20px 0;
        }
        .battle-images img {
            border: 3px solid #444;
            border-radius: 10px;
            height: 200px;
            width: 250px;
            object-fit: cover;
        }
        .vs {
            font-size: 2rem;
            color: #e63946;
            margin: 0 20px;
        }
        .result {
            font-size: 1.5rem;
            font-weight: bold;
            color: #f5f5f5;
            margin: 20px 0;
        }
        .winner, .podium {
            color: #4caf50;
        }
        .loser {
            color: #f44336;
        }
        .error {
            color: #ff9800;
        }
        .podium-images {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }
        .podium-images img {
            height: 200px;
            width: 250px;
            object-fit: cover;
        }
        .description-box {
            background-color: #444;
            color: #ddd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: left;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            width: 80%;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Força e informações dos personagens
            $team1 = [
                'Bahia' => ['name' => 'Sigma da Bahia', 'image' => 'imagens/sigmas/sigma_bahia.jpg', 'strength' => 1000, 'desc' => ''],
                'Ceará' => ['name' => 'Sigma do Ceará', 'image' => 'imagens/sigmas/sigma_ceara.gif', 'strength' => 900, 'desc' => ''],
                'Acre' => ['name' => 'Sigma do Acre', 'image' => 'imagens/sigmas/sigma_acre.jpg', 'strength' => 800, 'desc' => ''],
                'Madagascar' => ['name' => 'Sigmas de Madagascar', 'image' => 'imagens/sigmas/sigma_madagascar.jpg', 'strength' => 500, 'desc' => '']
            ];

            $team2 = [
                'CLThanos' => ['name' => 'CLThanos', 'image' => 'imagens/clts/clthanos.jpg', 'strength' => 1000, 'desc' => ''],
                'Omni Chad' => ['name' => 'Omni Chad', 'image' => 'imagens/clts/omni_chad.jpg', 'strength' => 900, 'desc' => ''],
                'Beta Supremo' => ['name' => 'Beta Supremo', 'image' => 'imagens/clts/beta_supremo.jpg', 'strength' => 800, 'desc' => ''],
                'Espetacular Homem-Desempregado' => ['name' => 'Espetacular Homem-Desempregado', 'image' => 'imagens/clts/esp_hoje_desempregado.jpg', 'strength' => 500, 'desc' => '']
            ];

            // Mensagens personalizadas
            $messages = [
                'Bahia-CLThanos' => 'CLThanos usou seu poder de estalar os dedos para transformar Sigma da Bahia em um CLT. Porém o Sigma da Bahia consegue escapar desse destino fatal usando seu "skibidi". Ambos são igualmente poderosos',
                'Bahia-Omni Chad' => 'O Sigma da Bahia mostrou sua superioridade com o "skibidi" contra Omni Chad, que, apesar de seu "mewing eterno", não conseguiu superar o poder absoluto de Bahia.',
                'Bahia-Beta Supremo' => 'Com seu poder lendário, o Sigma da Bahia derrotou o Beta Supremo, que, apesar de seu conhecimento profundo, não conseguiu superar a força do Sigma da Bahia.',
                'Bahia-Espetacular Homem-Desempregado' => 'O Sigma da Bahia esmagou o Espetacular Homem-Desempregado com sua força avassaladora, sem nem dar chance ao adversário.',
                
                'Ceará-CLThanos' => 'CLThanos venceu Sigma do Ceará com sua habilidade de fazer qualquer sigma se tornar CLT. O "mewing transcendental" do Ceará não foi suficiente para resistir ao poder de CLThanos.',
                'Ceará-Omni Chad' => 'O Sigma do Ceará e Omni Chad se enfrentaram em um combate equilibrado. Apesar do "mewing transcendental" do Ceará, não houve um vencedor claro e a batalha terminou em empate.',
                'Ceará-Beta Supremo' => 'O Sigma do Ceará mostrou sua força superior ao Beta Supremo, que não conseguiu superar o poder do Ceará, apesar de seu conhecimento profundo.',
                'Ceará-Espetacular Homem-Desempregado' => 'Sigma do Ceará venceu o Espetacular Homem-Desempregado com seu poder superior e habilidade estratégica, deixando o adversário sem chances.',
                
                'Acre-CLThanos' => 'CLThanos derrotou Sigma do Acre com sua habilidade de estalar os dedos e transformar qualquer sigma em um CLT. O Acre não conseguiu resistir ao poder absoluto de CLThanos.',
                'Acre-Omni Chad' => 'Omni Chad, com seu "mewing eterno", superou Sigma do Acre. O treinamento intenso de Acre não foi suficiente para vencer o poderoso Omni Chad.',
                'Acre-Beta Supremo' => 'Sigma do Acre e Beta Supremo lutaram em uma batalha equilibrada, resultando em um empate. Ambos mostraram grande habilidade, mas nenhum deles conseguiu vencer o outro.',
                'Acre-Espetacular Homem-Desempregado' => 'Sigma do Acre derrotou o Espetacular Homem-Desempregado com sua força e habilidades superiores, deixando o adversário sem chance.',
                
                'Madagascar-CLThanos' => 'CLThanos mostrou sua superioridade ao vencer os Sigmas de Madagascar. Seu poder de estalar os dedos foi mais que suficiente para superar o grupo de sigmas.',
                'Madagascar-Omni Chad' => 'Omni Chad derrotou os Sigmas de Madagascar com sua força e habilidades de "mewing eterno", mostrando que seu poder é imbatível.',
                'Madagascar-Beta Supremo' => 'Beta Supremo venceu os Sigmas de Madagascar com seu conhecimento profundo e habilidades superiores, superando o grupo de sigmas.',
                'Madagascar-Espetacular Homem-Desempregado' => 'Os Sigmas de Madagascar e o Espetacular Homem-Desempregado se enfrentaram em uma batalha equilibrada, resultando em um empate. Ambos mostraram grande habilidade, mas nenhum deles conseguiu superar o outro.',
            ];

            $selected1 = $_POST['Time1'] ?? null;
            $selected2 = $_POST['Time2'] ?? null;

            if ($selected1 && $selected2) {
                $character1 = $team1[$selected1] ?? null;
                $character2 = $team2[$selected2] ?? null;

                if ($character1 && $character2) {
                    $strength1 = $character1['strength'];
                    $strength2 = $character2['strength'];
                    $messageKey = "{$selected1}-{$selected2}";
                    $message = $messages[$messageKey] ?? '';

                    echo "<h2>Resultado da Batalha</h2>";
                    echo "<div class='battle-container'>";
                    echo "<div class='battle-images'>";
                    echo "<img src='{$character1['image']}' alt='{$character1['name']}'>";
                    echo "<div class='vs'>VS</div>";
                    echo "<img src='{$character2['image']}' alt='{$character2['name']}'>";
                    echo "</div>";

                    if ($strength1 > $strength2) {
                        echo "<p class='result winner'>O vencedor é: {$character1['name']}!</p>";
                        echo "<img src='{$character1['image']}' alt='{$character1['name']}' class='podium-images'>";
                        echo "<div class='description-box'>{$character1['desc']}<br><br>{$message}</div>";
                    } elseif ($strength2 > $strength1) {
                        echo "<p class='result winner'>O vencedor é: {$character2['name']}!</p>";
                        echo "<img src='{$character2['image']}' alt='{$character2['name']}' class='podium-images'>";
                        echo "<div class='description-box'>{$character2['desc']}<br><br>{$message}</div>";
                    } else {
                        echo "<p class='result'>Empate!</p>";
                        echo "<div class='podium-images'>";
                        echo "<img src='{$character1['image']}' alt='{$character1['name']}'>";
                        echo "<img src='{$character2['image']}' alt='{$character2['name']}'>";
                        echo "</div>";
                        echo "<div class='description-box'>Empate baseado nas forças similares dos personagens:<br><br>{$character1['desc']}<br><br>{$character2['desc']}<br><br>{$message}</div>";
                    }
                } else {
                    echo "<p class='error'>Personagem(s) não encontrado(s).</p>";
                }
            } else {
                echo "<p class='error'>Por favor, selecione um personagem de cada time.</p>";
            }
        }
        ?>
    </div>
</body>
</html>
