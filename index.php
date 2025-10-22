<?php
$bg_color = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $r = isset($_POST['r']) ? (int)$_POST['r'] : 0;
    $g = isset($_POST['g']) ? (int)$_POST['g'] : 0;
    $b = isset($_POST['b']) ? (int)$_POST['b'] : 0;

    
    $r = max(0, min(255, $r));
    $g = max(0, min(255, $g));
    $b = max(0, min(255, $b));

    
    $bg_color = "rgb($r, $g, $b)";
}


function displayCalendar($month) {
    
    if (!is_numeric($month) || $month < 1 || $month > 12) {
        echo "<p style='color: red;'>Ошибка: номер месяца должен быть от 1 до 12</p>";
        return;
    }

    //текущий год
    $year = date('Y');
    
    //первый день месяца и количество дней в месяце
    $firstDay = mktime(0, 0, 0, $month, 1, $year);
    $daysInMonth = date('t', $firstDay);
    $firstDayOfWeek = date('w', $firstDay);
    
    //Преобразуем воскресенье из 0 в 7 для удобства
    $firstDayOfWeek = $firstDayOfWeek == 0 ? 7 : $firstDayOfWeek;
    
    //Названия месяцев
    $monthNames = [
        1 => 'Январь', 2 => 'Февраль', 3 => 'Март', 4 => 'Апрель',
        5 => 'Май', 6 => 'Июнь', 7 => 'Июль', 8 => 'Август',
        9 => 'Сентябрь', 10 => 'Октябрь', 11 => 'Ноябрь', 12 => 'Декабрь'
    ];
    
    //Названия дней недели
    $dayNames = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
    
    //календарь
    echo "<div class='calendar'>";
    echo "<h3>{$monthNames[$month]} $year</h3>";
    echo "<table>";
    echo "<tr>";
    
    //Заголовки дней недели
    foreach ($dayNames as $day) {
        $weekendClass = ($day == 'Сб' || $day == 'Вс') ? 'weekend-header' : '';
        echo "<th class='$weekendClass'>$day</th>";
    }
    echo "</tr>";
    
    echo "<tr>";
    
    //Пустые ячейки перед первым днем месяца
    for ($i = 1; $i < $firstDayOfWeek; $i++) {
        echo "<td></td>";
    }
    
    //Заполняем числами месяца
    $currentDay = 1;
    $currentDayOfWeek = $firstDayOfWeek;
    
    while ($currentDay <= $daysInMonth) {

        $isWeekend = ($currentDayOfWeek == 6 || $currentDayOfWeek == 7);
        $dayClass = $isWeekend ? 'weekend' : 'weekday';
        
        //является ли день сегодняшним
        $isToday = ($currentDay == date('j') && $month == date('n') && $year == date('Y'));
        if ($isToday) {
            $dayClass .= ' today';
        }
        
        echo "<td class='$dayClass'>$currentDay</td>";
        
        
        if ($currentDayOfWeek == 7) {
            echo "</tr>";
            if ($currentDay < $daysInMonth) {
                echo "<tr>";
            }
            $currentDayOfWeek = 1;
        } else {
            $currentDayOfWeek++;
        }
        
        $currentDay++;
    }
    
    //оставшиеся ячейки последней строки
    while ($currentDayOfWeek <= 7) {
        echo "<td></td>";
        $currentDayOfWeek++;
    }
    
    echo "</tr>";
    echo "</table>";
    echo "</div>";
}
?>

<style>
.calendar {
    font-family: Arial, sans-serif;
    max-width: 400px;
    margin: 20px auto;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    background-color: #f9f9f9;
}

.calendar h3 {
    text-align: center;
    color: #333;
    margin-bottom: 15px;
}

.calendar table {
    width: 100%;
    border-collapse: collapse;
}

.calendar th {
    background-color: #e8e8e8;
    padding: 8px;
    text-align: center;
    font-weight: bold;
    border: 1px solid #ccc;
}

.calendar td {
    padding: 8px;
    text-align: center;
    border: 1px solid #ccc;
    height: 30px;
    vertical-align: middle;
}

.weekday {
    background-color: white;
    color: #333;
}

.weekend {
    background-color: #ffe6e6;
    color: #cc0000;
    font-weight: bold;
}

.weekend-header {
    background-color: #ffcccc;
    color: #cc0000;
}

.today {
    background-color: #007bff !important;
    color: white !important;
    font-weight: bold;
    border: 2px solid #0056b3 !important;
}

.calendar td:hover {
    background-color: #f0f0f0;
    cursor: pointer;
}

.color-preview {
            padding: 20px;
            margin: 10px 0;
            display: inline-block;
            border: 1px solid #000;
}
</style>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Color Settings</title>
</head>
<body>
    <form method="post">
        <label>R: <input type="number" name="r" min="0" max="255" required></label><br>
        <label>G: <input type="number" name="g" min="0" max="255" required></label><br>
        <label>B: <input type="number" name="b" min="0" max="255" required></label><br>
        <button type="submit">Accept</button>
    </form>

    <span class="color-preview" style="background-color: <?= $bg_color ?>;">
    </span>


    <div style="margin: 20px; text-align: center;">
    <form method="post" style="text-align: center; margin: 20px;">
        <label>Введите номер месяца (1-12): 
            <input type="number" name="month" min="1" max="12" required 
                   value="<?= isset($_POST['month']) ? htmlspecialchars($_POST['month']) : '' ?>">
        </label>
        <button type="submit">Показать календарь</button>
    </form>
</div>
</body>
</html>

<?php
// Обработка выбора месяца из формы
if (isset($_POST['month']) && is_numeric($_POST['month'])) {
    displayCalendar((int)$_POST['month']);
}
?>