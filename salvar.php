<?php
$file = 'passwords.json';

$data = json_decode(file_get_contents($file), true) ?? [];

$data[] = [
    'service'  => $_POST['service'],
    'user'     => $_POST['user'],
    'password' => $_POST['password'],
    'note'     => $_POST['note'],
    'created'  => date('Y-m-d H:i:s')
];

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

header('Location: index.php');
