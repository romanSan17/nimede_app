<?php
$xmlFile = 'names.xml';
$xml = simplexml_load_file($xmlFile) or die("Error: Cannot load XML file");

// Функция 1: найти двухбуквенные имена
function getTwoLetterNames($xml) {
    $result = [];
    foreach ($xml->dim2->dim3 as $name) {
        if (strlen((string)$name->name) == 2) {
            $result[] = (string)$name->name;
        }
    }
    return $result;
}

// Функция 2: найти иностранное имя по родному
function getForeignNameByNative($xml, $nativeName) {
    foreach ($xml->dim2->dim3 as $name) {
        if ((string)$name->native === $nativeName) {
            return (string)$name->foreign;
        }
    }
    return null;
}

// Функция 3: получить имена по полу
function getNamesByGender($xml, $gender) {
    $result = [];
    foreach ($xml->dim2->dim3 as $name) {
        if ((string)$name->gender === $gender) {
            $result[] = (string)$name->name;
        }
    }
    return $result;
}

// --- Вывод результатов ---
echo '<h2>Двухбуквенные имена:</h2>';
echo '<pre>';
print_r(getTwoLetterNames($xml));
echo '</pre>';

echo '<h2>Иностранное имя по родному (Алексей):</h2>';
echo '<pre>';
echo getForeignNameByNative($xml, 'Алексей');
echo '</pre>';

echo '<h2>Имена по полу (женские):</h2>';
echo '<pre>';
print_r(getNamesByGender($xml, 'F'));
echo '</pre>';
?>
