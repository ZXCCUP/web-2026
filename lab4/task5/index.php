<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Факториал числа (рекурсия)</title>
</head>
<body>
    <form method="POST" action="">
        <label>Введите число: </label>
        <input type="number" name="number" min="0" required>
        <button type="submit">Вычислить факториал</button>
    </form>
    
    <?php
    function factorial($n) {
        if ($n == 0) {
            return 1;
        } else {
            return $n * factorial($n - 1);
        }
    }
    
    function stringToInt($str) {
        $result = 0;
        for ($i = 0; $i < strlen($str); $i++) {
            if ($str[$i] >= '0' && $str[$i] <= '9') {
                $digit = ord($str[$i]) - ord('0');
                $result = $result * 10 + $digit;
            }
        }
        return $result;
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['number'])) {
        $numberInput = $_POST['number'];
        $hasError = false;
        $errorMessage = "";
        
        $numberStr = (string)$numberInput;
        $isValid = true;
        
        for ($i = 0; $i < strlen($numberStr); $i++) {
            if ($numberStr[$i] < '0' || $numberStr[$i] > '9') {
                $isValid = false;
                break;
            }
        }
        
        if (!$isValid) {
            $hasError = true;
            $errorMessage = "Ошибка: введите целое неотрицательное число";
        } else {
            $number = stringToInt($numberStr);
            
            if ($number < 0) {
                $hasError = true;
                $errorMessage = "Ошибка: факториал определен только для неотрицательных чисел";
            } elseif ($number > 20) {
                $hasError = true;
                $errorMessage = "Ошибка: число слишком большое (результат выходит за пределы 64-битного целого)";
            }
        }
        
        if (!$hasError) {
            $result = factorial($number);
            echo $result;
        } else {
            echo $errorMessage;
        }
    }
    ?>
</body>
</html>