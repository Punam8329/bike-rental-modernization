<?php

header('Content-Type: application/json');

$bikes = [

    [
        'name' => 'Mountain Bike',
        'price' => 500
    ],

    [
        'name' => 'Road Bike',
        'price' => 700
    ],

    [
        'name' => 'Electric Bike',
        'price' => 900
    ]
];

echo json_encode($bikes);