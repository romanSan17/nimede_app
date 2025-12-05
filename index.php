<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Сервис имен</title>
    <style>
        table {border-collapse: collapse; width: 60%;}
        th, td {border: 1px solid black; padding: 5px; text-align: left;}
        pre {background: #f4f4f4; padding: 10px;}
    </style>
</head>
<body>
<h1>Сервис имен</h1>

<h2>Таблица всех имен</h2>
<?php
// Применяем XSLT для отображения таблицы
$xml = new DOMDocument;
$xml->load('names.xml');

$xsl = new DOMDocument;
$xsl->load('names.xsl');

$proc = new XSLTProcessor;
$proc->importStyleSheet($xsl);

echo $proc->transformToXML($xml);
?>

<h2>Результаты функций</h2>
<?php
include 'functions.php'; // здесь ваши функции getTwoLetterNames, getForeignNameByNative, getNamesByGender

echo '<h3>Двухбуквенные имена:</h3><pre>';
print_r(getTwoLetterNames($xml));
echo '</pre>';

echo '<h3>Иностранное имя по родному (Алексей):</h3><pre>';
echo getForeignNameByNative($xml, 'Алексей');
echo '</pre>';

echo '<h3>Имена по полу (женские):</h3><pre>';
print_r(getNamesByGender($xml, 'F'));
echo '</pre>';
?>
</body>
</html><?php
