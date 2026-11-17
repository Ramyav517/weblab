<!DOCTYPE html>
<html>
<head>
<title>Scientific Calculator</title>

<style>
table {
    margin: auto;
    background-color: lightgoldenrodyellow;
    border: 2px solid black;
    padding: 15px;
    text-align: center;
}

input, select {
    padding: 8px;
    margin: 5px;
}

h2 {
    text-align: center;
}
</style>
</head>

<body>

<h2>SCIENTIFIC CALCULATOR</h2>

<form method="post">
<table>

<tr>
<td>Value 1:</td>
<td><input type="text" name="num1" required></td>
</tr>

<tr>
<td>Value 2:</td>
<td><input type="text" name="num2"></td>
</tr>

<tr>
<td>Operation:</td>
<td>
<select name="operation">
<option value="add">Addition (+)</option>
<option value="sub">Subtraction (-)</option>
<option value="mul">Multiplication (*)</option>
<option value="div">Division (/)</option>
<option value="square">Square</option>
<option value="sqrt">Square Root</option>
<option value="power">Power</option>
<option value="sin">Sin</option>
<option value="cos">Cos</option>
<option value="tan">Tan</option>
<option value="log">Log</option>
</select>
</td>
</tr>

<tr>
<td colspan="2">
<input type="submit" name="submit" value="Calculate">
</td>
</tr>

<?php
if(isset($_POST['submit']))
{
    $a = $_POST['num1'];
    $b = $_POST['num2'];
    $op = $_POST['operation'];

    if(is_numeric($a) && ($b == "" || is_numeric($b)))
    {
        $a = (float)$a;
        $b = (float)$b;

        switch($op)
        {
            case "add":
                $result = $a + $b;
                break;

            case "sub":
                $result = $a - $b;
                break;

            case "mul":
                $result = $a * $b;
                break;

            case "div":
                $result = ($b != 0) ? $a / $b : "Cannot divide by zero";
                break;

            case "square":
                $result = $a * $a;
                break;

            case "sqrt":
                $result = ($a >= 0) ? sqrt($a) : "Invalid number";
                break;

            case "power":
                $result = pow($a, $b);
                break;

            case "sin":
                $result = sin(deg2rad($a));
                break;

            case "cos":
                $result = cos(deg2rad($a));
                break;

            case "tan":
                $result = tan(deg2rad($a));
                break;

            case "log":
                $result = ($a > 0) ? log10($a) : "Invalid number";
                break;
        }

        echo "<tr><td colspan='2'>";
        echo "<h3>Result: $result</h3>";
        echo "</td></tr>";
    }
    else
    {
        echo "<tr><td colspan='2'>Enter valid numbers!</td></tr>";
    }
}
?>

</table>
</form>

</body>
</html>
