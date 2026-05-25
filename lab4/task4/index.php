<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Счастливые билеты</title>
</head>
<body>
    <form method="POST" action="">
        <label>Начальный номер билета: </label>
        <input type="text" name="start" maxlength="6" required>
        <br><br>
        <label>Конечный номер билета: </label>
        <input type="text" name="end" maxlength="6" required>
        <br><br>
        <button type="submit">Найти счастливые билеты</button>
    </form>
    
    <?php
    function isValidTicket($num) {
        if ($num < 0 || $num > 999999) {
            return false;
        }
        
        $num6 = $num;
        $digits = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $power = 1;
            for ($j = 0; $j < $i; $j++) {
                $power = $power * 10;
            }
            $digit = 0;
            while ($num6 >= $power) {
                $digit++;
                $num6 = $num6 - $power;
            }
            $digits[] = $digit;
        }
        
        $sum1 = 0;
        for ($i = 0; $i < 3; $i++) {
            $sum1 = $sum1 + $digits[$i];
        }
        
        $sum2 = 0;
        for ($i = 3; $i < 6; $i++) {
            $sum2 = $sum2 + $digits[$i];
        }
        
        if ($sum1 == $sum2) {
            return true;
        } else {
            return false;
        }
    }
    
    function formatNumber($num) {
        $result = "";
        $temp = $num;
        
        $digits = [];
        for ($i = 5; $i >= 0; $i--) {
            $power = 1;
            for ($j = 0; $j < $i; $j++) {
                $power = $power * 10;
            }
            $digit = 0;
            while ($temp >= $power) {
                $digit++;
                $temp = $temp - $power;
            }
            $digits[] = $digit;
        }
        
        for ($i = 0; $i < 6; $i++) {
            $result = $result . $digits[$i];
        }
        
        return $result;
    }
    
    function stringToNumber($str) {
        $result = 0;
        for ($i = 0; $i < strlen($str); $i++) {
            if ($str[$i] >= '0' && $str[$i] <= '9') {
                $digit = ord($str[$i]) - ord('0');
                $result = $result * 10 + $digit;
            }
        }
        return $result;
    }
    
    function validateTicketNumber($str) {
        if (strlen($str) != 6) {
            return false;
        }
        
        for ($i = 0; $i < strlen($str); $i++) {
            if ($str[$i] < '0' || $str[$i] > '9') {
                return false;
            }
        }
        
        return true;
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start']) && isset($_POST['end'])) {
        $startStr = $_POST['start'];
        $endStr = $_POST['end'];
        
        $hasError = false;
        $errorMessage = "";
        
        if (!validateTicketNumber($startStr)) {
            $hasError = true;
            $errorMessage = "Ошибка: начальный номер должен быть шестизначным числом";
        } elseif (!validateTicketNumber($endStr)) {
            $hasError = true;
            $errorMessage = "Ошибка: конечный номер должен быть шестизначным числом";
        } else {
            $startNum = stringToNumber($startStr);
            $endNum = stringToNumber($endStr);
            
            if ($startNum < 0 || $startNum > 999999) {
                $hasError = true;
                $errorMessage = "Ошибка: начальный номер должен быть от 000000 до 999999";
            } elseif ($endNum < 0 || $endNum > 999999) {
                $hasError = true;
                $errorMessage = "Ошибка: конечный номер должен быть от 000000 до 999999";
            } elseif ($startNum > $endNum) {
                $hasError = true;
                $errorMessage = "Ошибка: начальный номер не может быть больше конечного";
            }
        }
        
        if (!$hasError) {
            $found = false;
            
            for ($current = $startNum; $current <= $endNum; $current++) {
                if (isValidTicket($current)) {
                    echo formatNumber($current) . "<br>";
                    $found = true;
                }
            }
            
            if (!$found) {
                echo "Счастливых билетов в заданном диапазоне не найдено";
            }
        } else {
            echo $errorMessage;
        }
    }
    ?>
</body>
</html>