<!DOCTYPE html>
<html>
<head>
    <title>Calculadora de Juros Simples</title>
</head>
<body>
    <h2>Calculadora de Juros Simples</h2>
    
    <?php
    if (isset($_POST['capital']) && isset($_POST['taxa']) && isset($_POST['tempo'])) {
        $capital = filter_var($_POST['capital'], FILTER_SANITIZE_STRING);
        $taxa = filter_var($_POST['taxa'], FILTER_SANITIZE_STRING);
        $tempo = filter_var($_POST['tempo'], FILTER_SANITIZE_STRING);
        
        if (!empty($capital) && !empty($taxa) && !empty($tempo)) {
            $capital = floatval($capital);
            $taxa = floatval($taxa);
            $tempo = floatval($tempo);
            
            $juros = $capital * $taxa * $tempo;
            
            echo "<h3>Resultado:</h3>";
            echo "<p>Capital: R$ " . number_format($capital, 2, ',', '.') . "</p>";
            echo "<p>Taxa: " . number_format($taxa * 100, 2, ',', '.') . "%</p>";
            echo "<p>Tempo: " . $tempo . " meses</p>";
            echo "<p><strong>Juros Simples: R$ " . number_format($juros, 2, ',', '.') . "</strong></p>";
        } else {
            echo "<p style='color: red;'>Por favor, preencha todos os campos.</p>";
        }
    }
    ?>
    
    <form action="exer6.php" method="post">
        <label for="capital">Capital Investido (R$):</label><br>
        <input type="number" step="0.01" id="capital" name="capital" required><br><br>
        
        <label for="taxa">Taxa de Juro (decimal):</label><br>
        <input type="number" step="0.0001" id="taxa" name="taxa" placeholder="0.05 para 5%" required><br><br>
        
        <label for="tempo">Tempo (meses):</label><br>
        <input type="number" id="tempo" name="tempo" required><br><br>
        
        <input type="submit" value="Calcular Juros">
    </form>
</body>
</html>