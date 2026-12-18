<?php
$arr1 = [3, 7, 2, 7, 5, 3, 9];
$arr2 = [5, 8, 2, 8, 1, 4, 2];

$unique1 = array_unique($arr1);
$unique2 = array_unique($arr2);

$dup1 = count($arr1) - count($unique1);
$dup2 = count($arr2) - count($unique2);
$dupTotal = $dup1 + $dup2;

$merged = array_unique(array_merge($unique1, $unique2));

$reversed = [];
foreach ($merged as $item) {
    array_unshift($reversed, $item);
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №4 – Варіант 7</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h2>Лабораторна робота №4 (Варіант 7)</h2>

        <p><b>Масив 1:</b> <?php echo implode(", ", $arr1); ?></p>
        <p><b>Масив 2:</b> <?php echo implode(", ", $arr2); ?></p>
        <hr>

        <p><b>Масив 1 без дублікатів:</b> <?php echo implode(", ", $unique1); ?></p>
        <p><b>Масив 2 без дублікатів:</b> <?php echo implode(", ", $unique2); ?></p>
        <p><b>Кількість дублюючих елементів:</b> <?php echo $dupTotal; ?> (у першому: <?php echo $dup1; ?>, у другому: <?php echo $dup2; ?>)</p>
        <hr>

        <p><b>Об'єднаний масив без дублікатів:</b> <?php echo implode(", ", $merged); ?></p>
        <p><b>У зворотному порядку (foreach):</b> <?php echo implode(", ", $reversed); ?></p>
    </div>
</body>
</html>
