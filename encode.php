<?php
$data = [
    "nama" => "Argo",
    "umur" => 21,
    "hobi" => ["coding", "games", "gym"]
];

$jsonData = json_encode($data);

echo "Hasil JSON Encode: <br>";
echo $jsonData;
?>