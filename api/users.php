<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$data = [
    [
        "id" => 1,
        "name" => "Ahmad",
        "email" => "ahmad@example.com"
    ],
    [
        "id" => 2,
        "name" => "Budi",
        "email" => "budi@example.com"
    ],
    [
        "id" => 3,
        "name" => "Siti",
        "email" => "siti@example.com"
    ]
];

echo json_encode($data);