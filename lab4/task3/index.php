<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Знак зодиака</title>
</head>
<body>
    <form method="POST" action="">
        <label>Введите дату (в любом формате): </label>
        <input type="text" name="date" required>
        <button type="submit">Определить</button>
    </form>
    
    <?php
    function getZodiacSign($day, $month) {
        if (($month == 1 && $day >= 20) || ($month == 2 && $day <= 18)) {
            return "Водолей";
        } elseif (($month == 2 && $day >= 19) || ($month == 3 && $day <= 20)) {
            return "Рыбы";
        } elseif (($month == 3 && $day >= 21) || ($month == 4 && $day <= 19)) {
            return "Овен";
        } elseif (($month == 4 && $day >= 20) || ($month == 5 && $day <= 20)) {
            return "Телец";
        } elseif (($month == 5 && $day >= 21) || ($month == 6 && $day <= 20)) {
            return "Близнецы";
        } elseif (($month == 6 && $day >= 21) || ($month == 7 && $day <= 22)) {
            return "Рак";
        } elseif (($month == 7 && $day >= 23) || ($month == 8 && $day <= 22)) {
            return "Лев";
        } elseif (($month == 8 && $day >= 23) || ($month == 9 && $day <= 22)) {
            return "Дева";
        } elseif (($month == 9 && $day >= 23) || ($month == 10 && $day <= 22)) {
            return "Весы";
        } elseif (($month == 10 && $day >= 23) || ($month == 11 && $day <= 21)) {
            return "Скорпион";
        } elseif (($month == 11 && $day >= 22) || ($month == 12 && $day <= 21)) {
            return "Стрелец";
        } else {
            return "Козерог";
        }
    }
    
    function extractNumbers($str) {
        $numbers = [];
        $currentNum = "";
        
        for ($i = 0; $i < strlen($str); $i++) {
            $char = $str[$i];
            if ($char >= '0' && $char <= '9') {
                $currentNum = $currentNum . $char;
            } else {
                if ($currentNum !== "") {
                    $numbers[] = $currentNum;
                    $currentNum = "";
                }
            }
        }
        
        if ($currentNum !== "") {
            $numbers[] = $currentNum;
        }
        
        return $numbers;
    }
    
    function stringToInt($str) {
        $result = 0;
        for ($i = 0; $i < strlen($str); $i++) {
            $digit = ord($str[$i]) - ord('0');
            $result = $result * 10 + $digit;
        }
        return $result;
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['date'])) {
        $dateInput = $_POST['date'];
        $hasError = false;
        $errorMessage = "";
        
        if ($dateInput === "") {
            $hasError = true;
            $errorMessage = "Ошибка: дата не может быть пустой";
        } else {
            $numbers = extractNumbers($dateInput);
            
            if (count($numbers) != 3) {
                $hasError = true;
                $errorMessage = "Ошибка: в строке должно быть 3 числа (день, месяц, год)";
            } else {
                $num1 = stringToInt($numbers[0]);
                $num2 = stringToInt($numbers[1]);
                $num3 = stringToInt($numbers[2]);
                
                $day = 0;
                $month = 0;
                $year = 0;
                $found = false;
                
                $allNumbers = [$num1, $num2, $num3];
                
                $validCombinations = [];
                
                for ($i = 0; $i < 3; $i++) {
                    for ($j = 0; $j < 3; $j++) {
                        if ($i != $j) {
                            $testDay = $allNumbers[$i];
                            $testMonth = $allNumbers[$j];
                            $testYear = $allNumbers[3 - $i - $j];
                            
                            if ($testDay >= 1 && $testDay <= 31 && $testMonth >= 1 && $testMonth <= 12) {
                                $validDate = false;
                                
                                if ($testMonth == 2) {
                                    if ($testDay <= 29) {
                                        $validDate = true;
                                    }
                                } elseif ($testMonth == 4 || $testMonth == 6 || $testMonth == 9 || $testMonth == 11) {
                                    if ($testDay <= 30) {
                                        $validDate = true;
                                    }
                                } else {
                                    if ($testDay <= 31) {
                                        $validDate = true;
                                    }
                                }
                                
                                if ($validDate) {
                                    $validCombinations[] = [
                                        'day' => $testDay,
                                        'month' => $testMonth,
                                        'year' => $testYear,
                                        'yearValue' => $testYear
                                    ];
                                }
                            }
                        }
                    }
                }
                
                if (count($validCombinations) == 0) {
                    $hasError = true;
                    $errorMessage = "Ошибка: не удалось определить корректную дату";
                } else {
                    if (count($validCombinations) == 1) {
                        $day = $validCombinations[0]['day'];
                        $month = $validCombinations[0]['month'];
                        $year = $validCombinations[0]['year'];
                        $found = true;
                    } else {
                        $bestCombination = null;
                        $maxYear = -1;
                        
                        for ($k = 0; $k < count($validCombinations); $k++) {
                            if ($validCombinations[$k]['year'] > $maxYear) {
                                $maxYear = $validCombinations[$k]['year'];
                                $bestCombination = $validCombinations[$k];
                            }
                        }
                        
                        $day = $bestCombination['day'];
                        $month = $bestCombination['month'];
                        $year = $bestCombination['year'];
                        $found = true;
                    }
                }
                
                if (!$hasError && $found) {
                    if ($year < 1 || $year > 9999) {
                        $hasError = true;
                        $errorMessage = "Ошибка: год должен быть от 1 до 9999";
                    } else {
                        $daysInMonth = 31;
                        if ($month == 4 || $month == 6 || $month == 9 || $month == 11) {
                            $daysInMonth = 30;
                        } elseif ($month == 2) {
                            $daysInMonth = 28;
                            $isLeap = false;
                            if ($year % 4 == 0) {
                                if ($year % 100 == 0) {
                                    if ($year % 400 == 0) {
                                        $isLeap = true;
                                    }
                                } else {
                                    $isLeap = true;
                                }
                            }
                            if ($isLeap) {
                                $daysInMonth = 29;
                            }
                        }
                        
                        if ($day > $daysInMonth) {
                            $hasError = true;
                            $errorMessage = "Ошибка: в указанном месяце нет такого дня";
                        }
                    }
                }
            }
        }
        
        if (!$hasError) {
            $zodiac = getZodiacSign($day, $month);
            echo $zodiac;
        } else {
            echo $errorMessage;
        }
    }
    ?>
</body>
</html>