<!DOCTYPE html>
<html>
<head>
    <title>Divisão de Dois Números</title>
</head>
<body>
    <h2>Divisão de Dois Números</h2>
    
    <?php
    if (isset($_POST['numeroA']) && isset($_POST['numeroB'])) {
        $numeroA = filter_var($_POST['numeroA'], FILTER_SANITIZE_STRING);
        $numeroB = filter_var($_POST['numeroB'], FILTER_SANITIZE_STRING);
        
        if (!empty($numeroA) && !empty($numeroB)) {
            $numeroA = floatval($numeroA);
            $numeroB = floatval($numeroB);
            
            if ($numeroB != 0) {
                $divisao = $numeroA / $numeroB;
                
                echo "<h3>Resultado:</h3>";
                echo "<p>A = " . $numeroA . "</p>";
                echo "<p>B = " . $numeroB . "</p>";
                echo "<p><strong>Divisão: " . number_format($divisao, 2, ',', '.') . "</strong></p>";
            } else {
                echo "<p style='color: red;'>Erro: Divisão por zero não é permitida!</p>";
            }
        } else {
            echo "<p style='color: red;'>Por favor, preencha todos os campos.</p>";
        }
    }
    ?>
    
    <form action="exer5.php" method="post">
        <label for="numeroA">Número A (dividendo):</label><br>
        <input type="number" id="numeroA" name="numeroA" required><br><br>
        
        <label for="numeroB">Número B (divisor):</label><br>
        <input type="number" id="numeroB" name="numeroB" required><br><br>
        
        <input type="submit" value="Calcular Divisão">
    </form>
</body>
</html>