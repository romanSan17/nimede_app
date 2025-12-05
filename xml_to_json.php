<?php
$xmlFile = 'names.xml';
$jsonFile = 'names.json';

$xml = simplexml_load_file($xmlFile) or die("Error: Cannot load XML file");
$jsonData = json_encode($xml, JSON_PRETTY_PRINT);
file_put_contents($jsonFile, $jsonData);

// add name
function addNameToJSON($jsonFile, $newName) {
    $data = json_decode(file_get_contents($jsonFile), true);
    // Добавляем нового человека в массив dim2->dim3
    $data['dim2']['dim3'][] = [
        "@attributes" => ["id" => $newName["@id"]],
        "name" => $newName["name"],
        "gender" => $newName["gender"],
        "native" => $newName["native"],
        "foreign" => $newName["foreign"]
    ];
    file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// test
$newName = [
    "@id" => "4",
    "name" => "Tom",
    "gender" => "M",
    "native" => "Том",
    "foreign" => "Tom"
];
addNameToJSON($jsonFile, $newName);

echo file_get_contents($jsonFile);
?>
