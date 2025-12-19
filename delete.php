<?php
$file = 'passwords.json';
$id = $_GET['id'] ?? null;

$data = json_decode(file_get_contents($file), true) ?? [];

if(isset($data[$id])) {
    unset($data[$id]);
    $data = array_values($data);
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

header('Location: index.php');
