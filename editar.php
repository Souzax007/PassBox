<?php
$file = 'passwords.json';

$data = json_decode(file_get_contents($file), true) ?? [];

$id = $_POST['id'];

if (isset($data[$id])) {
    $data[$id] = [
        'service'  => $_POST['service'],
        'user'     => $_POST['user'],
        'password' => $_POST['password'],
        'note'     => $_POST['note'] ?? '',
        'updated'  => date('Y-m-d H:i:s')
    ];

    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

header('Location: index.php');
