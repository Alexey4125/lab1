<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторная работа №1</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .result { font-weight: bold; color: green; font-size: 1.2em; }
    </style>
</head>
<body>
    <h1>Вычисление площади треугольника</h1>
    <?php
        // Данные файла
        $a = 10; 
        $h = 5;     
        
        // Площадь
        $S = 0.5 * $a * $h;
        
        echo "<p>Основание: " . $a . "</p>";
        echo "<p>Высота: " . $h . "</p>";
        echo "<p class='result'>Площадь треугольника: " . $S . "</p>";
    ?>
</body>
</html>