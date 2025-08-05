<!DOCTYPE html>
<html>
<head>
    <title>Calculator using UDF</title>
</head>
<body>

<h2> Calculator</h2>

<form method="post">
    <input type="number" name="num1" placeholder="Enter first number" required>
    <br><br>
    <input type="number" name="num2" placeholder="Enter second number" required>
    <br><br>
    <select name="operation" required>
        <option value="+">Addition (+)</option>
        <option value="-">Subtraction (-)</option>
        <option value="*">Multiplication (*)</option>
        <option value="/">Division (/)</option>
    </select>
    
    <br><br>
    <input type="submit" name="calculate" value="Calculate">
</form>

<?php
function calculate($num1, $num2, $operation) 
{
    switch ($operation) 
    {
        case '+':
            return $num1 + $num2;
        case '-':
            return $num1 - $num2;
        case '*':
            return $num1 * $num2;
        case '/':
            return $num2 != 0 ? $num1 / $num2 : "Cannot divide by zero!";
    }
}

if (isset($_POST['calculate'])) 
{
    $n1 = $_POST['num1'];
    $n2 = $_POST['num2'];
    $op = $_POST['operation'];

    $result = calculate($n1, $n2, $op);
    echo "<h3>Result: $result</h3>";
}
?>

</body>
</html>