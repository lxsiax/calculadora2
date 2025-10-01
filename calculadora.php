<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>resultado</title>
</head>
<body>
    <?php /*
    $op1 = trim($_GET['op1']);
    $op2 = trim($_GET['op2']);
    $op3 = trim($_GET['ope']);

    if ($op3 == '+') {
    $resultado = $op1 + $op2;} 
    else if ($op3 == '-') {
        $resultado = $op1 - $op2;}
    else if ($op3 == '/') {
        $resultado = $op1 / $op2;}
    else if ($op3 == '*') {
        $resultado = $op1 * $op;}*/
    
    function calcular_resultado($op1, $op2, $op) { 
        switch ($op) {
            case "+":
                $res = $op1 + $op2;
                break;
            case "-":
                $res = $op1 - $op2;
                break;
            case "*":
                $res = $op1 * $op2;
                break;
            case "/":
                $res = $op1 / $op2;
                break;
                default: 
                $res = null;
    }
        return $res;
    }
    function obtener_get($num) {
        return isset($_GET[$num]) ? trim($_GET[$num]) : null;
    }
    $op1 = obtener_get('op1');
    $op2 = obtener_get('op2');
    $op = obtener_get('op'); 
    
    ?>
    <form action="calculadora.php" method="get">
        <label for="op1">Primer operando<sup>(*)</sup>:</label>
        <input type="text" name="op1" id="op1">
        <br>
        <label for="op2">Segundo operando<sup>(*)</sup>:</label>
        <input type="text" name="op2" id="op2">
        <br>
        <label for="op">Operación</label>
        <select name="op"  id="op">
            <option value="+">Sumar</option>
            <option value="-">Restar</option>
            <option value="*">Multiplicar</option>
            <option value="/">Dividir</option>
        </select>
        <br>
        <button type="submit">Calcular</button>
    </form> 
    <?php 
    if (isset($op1, $op2, $op)) {
    $res = calcular_resultado($op1, $op2, $op);

    if ($res === null) {
        echo "<h3>Error: el operador es incorrecto</h3>";
    } else {
        echo "<h3>El resultado de $op1 $op $op2 es $res</h3>";
    } 
    }
    ?>
    <?php if (isset($res)): ?>
    <h3>El resultado de <?= $op1 . $op . $op2 ?> es <?= $res ?></h3>
    <?php else: ?>
        <h3>Error: el operador es incorrecto</h3>
    <?php endif ?>
</body>
</html>