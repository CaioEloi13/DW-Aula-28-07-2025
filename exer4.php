<!DOCTYPE html>
<html>
<head>
    <title>Soma de Dois Números</title>
</head>
<body>
    <h2>Soma de Dois Números</h2>
    
    <?php
    if (isset($_POST['numeroA']) && isset($_POST['numeroB'])) {
        $numeroA = filter_var($_POST['numeroA'], FILTER_SANITIZE_STRING);
        $numeroB = filter_var($_POST['numeroB'], FILTER_SANITIZE_STRING);
        
        if (!empty($numeroA) && !empty($numeroB)) {
            $numeroA = floatval($numeroA);
            $numeroB = floatval($numeroB);
            $soma = $numeroA + $numeroB;
            
            echo "<h3>Resultado:</h3>";
            echo "<p>A = " . $numeroA . "</p>";
            echo "<p>B = " . $numeroB . "</p>";
            echo "<p><strong>Soma: " . $soma . "</strong></p>";
        } else {
            echo "<p style='color: red;'>Por favor, preencha todos os campos.</p>";
        }
    }
    ?>
    
    <form action="exer4.php" method="post">
        <label for="numeroA">Número A:</label><br>
        <input type="number" id="numeroA" name="numeroA" required><br><br>
        
        <label for="numeroB">Número B:</label><br>
        <input type="number" id="numeroB" name="numeroB" required><br><br>
        
        <input type="submit" value="Calcular Soma">
    </form>
</body>
</html>