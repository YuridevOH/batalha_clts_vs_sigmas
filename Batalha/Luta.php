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
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
            text-align: center;
        }
        h2 {
            color: #f5f5f5;
            margin: 20px 0;
            font-size: 2rem;
            border-bottom: 2px solid #f5f5f5;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        td {
            padding: 15px;
            text-align: center;
            vertical-align: top;
        }
        img {
            border: 3px solid #444;
            border-radius: 10px;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        img:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        .description-btn {
            cursor: pointer;
            color: #f5f5f5;
            text-decoration: none;
            font-weight: 600;
            background-color: #444;
            border: 2px solid #555;
            border-radius: 12px;
            padding: 8px 16px;
            margin-top: 10px;
            display: inline-block;
            transition: background-color 0.3s, border-color 0.3s, transform 0.3s;
        }
        .description-btn:hover {
            background-color: #555;
            border-color: #666;
            transform: scale(1.05);
        }
        .description {
            display: none;
            margin-top: 10px;
            color: #ddd;
            text-align: left;
            padding: 15px;
            background-color: #444;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        input[type="radio"] {
            margin: 10px 0;
            accent-color: #f5f5f5;
        }
        .vs {
            font-size: 2rem;
            color: #e63946;
            margin: 30px 0;
        }
        .submit-btn {
            padding: 12px 25px;
            background-color: #3a3a3a;
            border: none;
            color: #f5f5f5;
            font-size: 18px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .submit-btn:hover {
            background-color: #575757;
        }
    </style>
</head>
<body>
    <div class="container">
        <form method="POST" action="Batalha.php">
            <h2>SIGMAS</h2>
            <table>
                <tr>
                    <?php
                    $team1 = [
                        ['name' => 'Sigma da Bahia', 'image' => 'imagens/sigmas/sigma_bahia.jpg', 'value' => 'Bahia', 'desc' => 'Líder dos sigmas regionais, o Sigma da Bahia ocupa o topo do ranking dos sigmas mais poderosos. Com sua habilidade única, "skibidi", ele pode moggar betas e causar sérios debuffs aos CLTs a um raio de 1km. Seus feitos incluem: pegar a Sofia Espanha, alcançar mestre no Free Fire em 1 dia, dominar a técnica "3 capa, deitei" e durante a primeira guerra contra os CLTs, parou ela apenas gritando "receba!".', 'strength' => 1000],
                        ['name' => 'Sigma do Ceará', 'image' => 'imagens/sigmas/sigma_ceara.gif', 'value' => 'Ceará', 'desc' => 'Sigma do Ceará é um dos sigmas regionais, assim como o Sigma da Bahia. Porém a única diferença é que ele conseguiu fazer um "mewing transcendental", coisa que nem o próprio Sigma da Bahia conseguiu fazer, e esse mewing fez crescer sua cabeça; fazendo com que com seu "mewing transcendental", ele quase consiga chegar no nível do Sigma da Bahia.', 'strength' => 800],
                        ['name' => 'Sigma do Acre e Burrigma', 'image' => 'imagens/sigmas/sigma_acre.jpg', 'value' => 'Acre', 'desc' => 'Sigma do Acre tentou peitar o Sigma da Bahia para tomar seu posto como sigma mais forte, tomou um amassado e foi exilado para o Acre. Ele ficou por lá e se tornou o Sigma do Acre. Recrutou um beta que achou pelo caminho e o treinou, agora o beta se tornou Burrigma, um aspirante a sigma. Sigma do Acre e Burrigma estão treinando todos os dias para derrotar o Sigma da Bahia e se tornarem o top 1 do servidor.', 'strength' => 600],
                        ['name' => 'Sigmas de Madagascar', 'image' => 'imagens/sigmas/sigma_madagascar.jpg', 'value' => 'Madagascar', 'desc' => 'Os Sigmas de Madagascar buscam incansavelmente o Acre. Eles fingem serem betas para passarem despercebidos pelos "normies". Eles querem ir para o Acre, pois idealizam que lá seja um paraíso, um lugar onde há góticas rabudas para todos e onde eles possam assistir Bora Bill sem serem julgados.', 'strength' => 500]
                    ];
                    foreach ($team1 as $key => $character) {
                        $radioId = "radio{$key}";
                        echo "<td>
                            <div style='margin-bottom: 15px;'>
                                <div style='font-size: 1.2rem; color: #f5f5f5;'>{$character['name']}</div>
                                <img src='{$character['image']}' alt='{$character['name']}' height='200' width='250' onclick=\"selectCharacter('$radioId')\"><br>
                                <input type='radio' name='Time1' id='$radioId' value='{$character['value']}'>
                                <div class='description-btn' onclick=\"toggleDescription('desc{$key}')\">Ver Descrição</div>
                                <div id='desc{$key}' class='description'>
                                    {$character['desc']}
                                </div>
                            </div>
                        </td>";
                    }
                    ?>
                </tr>
            </table>
            
            <div class="vs">VS</div>
            
            <h2>CLTs</h2>
            <table>
                <tr>
                    <?php
                    $team2 = [
                        ['name' => 'CLThanos', 'image' => 'imagens/clts/clthanos.jpg', 'value' => 'CLThanos', 'desc' => 'CLThanos, com um estalar de dedos, pode fazer qualquer sigma virar CLT. E a partir do momento que você se torna um CLT, você deixa de ser sigma automaticamente. De acordo com CLThanos: "Não há sigma que resista a 12 horas de trabalho". CLThanos cumpre essa regra empregando todos pelo caminho usando os direitos trabalhistas: FGTS, Seguro Desemprego, Férias Remuneradas, Vale Transporte, Vale Refeição. Seu Ultimato é a "carteira de trabalho", capaz de aterrorizar até mesmo um sigma.', 'strength' => 1000],
                        ['name' => 'Omni Chad', 'image' => 'imagens/clts/omni_chad.jpg', 'value' => 'Omni Chad', 'desc' => 'Omni Chad, pai do Intrabalhável, saiu do nível de sigma e se tornou "chad", pois agora ele é CLT. Após ser convertido à CLT, obteve o poder do "mewing eterno" após "moggar" incontáveis planetas durante seu treinamento para enfrentar os sigmas. O poder do "mewing eterno" é equiparável ao "skibidi" dos sigmas, fazendo Omni Chad um grande desafio para os sigmas.', 'strength' => 900],
                        ['name' => 'Beta Supremo', 'image' => 'imagens/clts/beta_supremo.jpg', 'value' => 'Beta Supremo', 'desc' => 'O Beta Supremo tem conhecimento sobre tudo o que um sigma pode e deve fazer. Porém, pelo seu pessimismo, ele não consegue ser um alfa e nunca vai chegar a ser um sigma, caindo para o lado sombrio e se tornando inimigo dos sigmas e aliado dos CLTs.', 'strength' => 800],
                        ['name' => 'Espetacular Homem-Desempregado', 'image' => 'imagens/clts/esp_hoje_desempregado.jpg', 'value' => 'Espetacular Homem-Desempregado', 'desc' => 'O Espetacular Homem-Desempregado é um caso raro de CLT. Ele foi considerado um "super beta" e se tornou CLT depois de anos tentando, mas sem sucesso, encontrar um trabalho. Agora, usa sua condição de desempregado como vantagem em batalha, causando desespero e aflição nos sigmas. Sua habilidade especial é oferecer vaga de emprego no Atacadão: 12 horas por dia, escala 6x1 e salário de R$650.', 'strength' => 700]
                    ];
                    foreach ($team2 as $key => $character) {
                        $radioId = "radio" . ($key + 4); // Usando IDs diferentes para evitar conflito com os do Time1
                        echo "<td>
                            <div style='margin-bottom: 15px;'>
                                <div style='font-size: 1.2rem; color: #f5f5f5;'>{$character['name']}</div>
                                <img src='{$character['image']}' alt='{$character['name']}' height='200' width='250' onclick=\"selectCharacter('$radioId')\"><br>
                                <input type='radio' name='Time2' id='$radioId' value='{$character['value']}'>
                                <div class='description-btn' onclick=\"toggleDescription('desc" . ($key + 4) . "')\">Ver Descrição</div>
                                <div id='desc" . ($key + 4) . "' class='description'>
                                    {$character['desc']}
                                </div>
                            </div>
                        </td>";
                    }
                    ?>
                </tr>
            </table>
            <button type="submit" class="submit-btn">Decidir Batalha</button>
        </form>
    </div>
    <script>
        function selectCharacter(radioId) {
            document.getElementById(radioId).checked = true;
        }

        function toggleDescription(descId) {
            const desc = document.getElementById(descId);
            desc.style.display = desc.style.display === 'block' ? 'none' : 'block';
        }
    </script>
</body>
</html>
