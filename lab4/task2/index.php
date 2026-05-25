<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Цифра в слово</title>
</head>
<body>
    <form method="POST" action="">
        <label>Введите цифру (0-9): </label>
        <input type="number" name="digit" min="0" max="9" step="1" required>
        <button type="submit">Преобразовать</button>
    </form>
    
    <?php
    function digitToWord($digit) {
        if ($digit == 0) {
            return "Ноль";
        } elseif ($digit == 1) {
            return "Один";
        } elseif ($digit == 2) {
            return "Два";
        } elseif ($digit == 3) {
            return "Три";
        } elseif ($digit == 4) {
            return "Четыре";
        } elseif ($digit == 5) {
            return "Пять";
        } elseif ($digit == 6) {
            return "Шесть";
        } elseif ($digit == 7) {
            return "Семь";
        } elseif ($digit == 8) {
            return "Восемь";
        } elseif ($digit == 9) {
            return "Девять";
        } else {
            return "Ошибка";
        }
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['digit'])) {
        $digitInput = $_POST['digit'];
        $digit = 0;
        $hasError = false;
        
        $digitStr = (string)$digitInput;
        $isValid = true;
        
        for ($i = 0; $i < strlen($digitStr); $i++) {
            if ($digitStr[$i] < '0' || $digitStr[$i] > '9') {
                $isValid = false;
                break;
            }
        }
        
        if ($isValid && $digitStr !== '') {
            for ($i = 0; $i < strlen($digitStr); $i++) {
                $d = ord($digitStr[$i]) - ord('0');
                $digit = $digit * 10 + $d;
            }
            
            if ($digit < 0 || $digit > 9) {
                $hasError = true;
            }
        } else {
            $hasError = true;
        }
        
        if (!$hasError) {
            $result = digitToWord($digit);
            echo $result;
        } else {
            echo "Ошибка: введите цифру от 0 до 9";
        }
    }
    ?>
</body>
</html>