<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Високосный год</title>
</head>
<body>
    <form method="POST" action="">
        <label>Введите год: </label>
        <input type="number" name="year" min="1" max="30000" required>
        <button type="submit">Проверить</button>
    </form>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['year'])) {
        
        $yearInput = $_POST['year'];
        $year = 0;
        $hasError = false;
        
        $yearStr = (string)$yearInput;
        $isValid = true;
        
        for ($i = 0; $i < strlen($yearStr); $i++) {
            if ($yearStr[$i] < '0' || $yearStr[$i] > '9') {
                $isValid = false;
                break;
            }
        }
        
        if ($isValid && $yearStr !== '') {
            for ($i = 0; $i < strlen($yearStr); $i++) {
                $digit = ord($yearStr[$i]) - ord('0');
                $year = $year * 10 + $digit;
            }
            
            if ($year < 1 || $year > 30000) {
                $hasError = true;
            }
        } else {
            $hasError = true;
        }
        
        if (!$hasError) {
            $isLeap = false;
            
            if ($year % 4 == 0) {
                if ($year % 100 == 0) {
                    if ($year % 400 == 0) {
                        $isLeap = true;
                    } else {
                        $isLeap = false;
                    }
                } else {
                    $isLeap = true;
                }
            } else {
                $isLeap = false;
            }
            
            if ($isLeap) {
                echo "YES";
            } else {
                echo "NO";
            }
        } else {
            echo "Ошибка: введите целое число от 1 до 30000";
        }
    }
    ?>
</body>
</html>