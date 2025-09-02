<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>PHP Calculator</title>
</head>

<body>
    <div class="calculator">
        <h2>Mini Calculator</h2>
        <form method="post">
            <input type="number" step="0.01" name="num1" placeholder="Enter first number" required><br>
            <input type="number" step="0.01" name="num2" placeholder="Enter second number" required><br>

            <div class="buttons">
                <button type="submit" name="operation" value="add">Addition</button>
                <button type="submit" name="operation" value="subtract">Subtraction</button>
                <button type="submit" name="operation" value="multiply">Multiplication</button>
                <button type="submit" name="operation" value="divide">Division</button>
            </div>

            <button type="submit" name="operation" value="clear" class="clear-btn">Clear</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $operation = $_POST['operation'];

            if ($operation == "clear") {
                $result = "";
            } else {
                $num1 = (float) $_POST['num1'];
                $num2 = (float) $_POST['num2'];
                $result = null;

                if ($operation == "add") {
                    $result = $num1 + $num2;
                } elseif ($operation == "subtract") {
                    $result = $num1 - $num2;
                } elseif ($operation == "multiply") {
                    $result = $num1 * $num2;
                } elseif ($operation == "divide") {
                    if ($num2 != 0) {
                        $result = $num1 / $num2;
                    } else {
                        $result = "Error: Division by zero";
                    }
                }

                if (is_numeric($result)) {
                    $result = round($result, 2);
                }
            }

            if ($result !== "") {
                echo "<div class='result'>Result: <strong>$result</strong></div>";
            }
        }
        ?>
    </div>
</body>
</html>