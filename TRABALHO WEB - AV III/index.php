<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Busca de Informações de Países</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            text-align: center; 
            margin-top: 50px; 
            background-color: #f9f9f9;
        }
        .container { 
            max-width: 600px; 
            margin: 0 auto; 
            border: 1px solid #ccc; 
            padding: 20px; 
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1); 
            border-radius: 8px; 
            background: #fff;
        }
        .form-group { margin-bottom: 20px; }
        input[type="text"] { 
            padding: 10px; 
            width: 70%; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
        }
        button { 
            padding: 10px 15px; 
            background-color: #007bff; 
            color: white; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        button:hover { background-color: #0056b3; }
        .result { 
            margin-top: 30px; 
            text-align: left; 
            padding: 15px; 
            border-top: 1px solid #eee; 
        }
        .info-item { margin: 10px 0; }
        .flag { 
            margin-top: 20px; 
            max-width: 250px; 
            height: auto; 
            border: 1px solid #ddd; 
            padding: 5px; 
            box-shadow: 1px 1px 3px rgba(0,0,0,0.1); 
        }
        h2 { 
            color: #333; 
            border-bottom: 2px solid green; 
            padding-bottom: 10px; 
        }
        .error { 
            color: red; 
            font-weight: bold; 
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>🌎 Buscar Dados do País</h1>
        
        <form method="GET" action="">
            <div class="form-group">
                <input type="text" name="country_name" placeholder="Digite o nome do país (ex: Brazil, France)" 
                       value="<?php echo htmlspecialchars($_GET['country_name'] ?? ''); ?>" required>
                <button type="submit">Buscar</button>
            </div>
        </form>

<?php
if (isset($_GET['country_name']) && !empty($_GET['country_name'])) {
    
    $country_name = trim($_GET['country_name']);
    
    // ✅ Endpoint correto da API REST Countries
    $api_url = "https://restcountries.com/v3.1/name/" . urlencode($country_name) . "?fields=name,capital,region,population,flags";

    $json_data = @file_get_contents($api_url);

    if ($json_data === FALSE) {
        echo "<div class='error'>Erro ao acessar a API. Verifique sua conexão ou o endpoint.</div>";
    } else {
        $country_data = json_decode($json_data, true);

        if (!is_array($country_data) || empty($country_data) || isset($country_data['status'])) {
            echo "<div class='error'>País <strong>'".$country_name."'</strong> não encontrado. Tente um nome diferente.</div>";
        } else {
            $country = $country_data[0];

            $common_name = $country['name']['common'] ?? $country_name;
            $capital = $country['capital'][0] ?? 'N/A';
            $regiao = $country['region'] ?? 'N/A';
            
            $populacao_raw = $country['population'] ?? 0;
            $populacao_formatada = number_format($populacao_raw, 0, ',', '.');
            
            $flag_url = $country['flags']['png'] ?? '';

            ?>
            <div class="result">
                <h2>Informações sobre: <?php echo htmlspecialchars($common_name); ?></h2>
                
                <div class="info-item">
                    <strong>Capital:</strong> <?php echo htmlspecialchars($capital); ?>
                </div>
                
                <div class="info-item">
                    <strong>Região:</strong> <?php echo htmlspecialchars($regiao); ?>
                </div>
                
                <div class="info-item">
                    <strong>População:</strong> <?php echo htmlspecialchars($populacao_formatada); ?> habitantes
                </div>

                <?php if (!empty($flag_url)): ?>
                    <img src="<?php echo htmlspecialchars($flag_url); ?>" alt="Bandeira de <?php echo htmlspecialchars($common_name); ?>" class="flag">
                <?php else: ?>
                    <div class="info-item">Bandeira: N/A</div>
                <?php endif; ?>
            </div>
            <?php
        }
    }
}
?>
    </div>
    
    <p style="margin-top: 40px;">
        <small>Pode ser utilizado qualquer endpoint disponibilizado na documentação para a busca do país. Caso queira trazer mais dados, pode trazer também.</small>
    </p>

</body>
</html>
