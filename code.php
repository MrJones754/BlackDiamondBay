<?php

use Dom\DocumentType;




// FormData from html calender//









//Feature Grid//

$featureGrid = [
    'water' => [
        'economy' => 'pool',
        'basic' => 'scuba diving',
        'premium' => 'olympic pool',
        'superior' => 'waterpark with fire and minibar'
    ],
    'games' => [
        'economy' => 'yahtzee',
        'basic' => 'ping pong table',
        'premium' => 'PS5',
        'superior' => 'casino'
    ],
    'media' => [
        'economy' => 'mp3 player',
        'basic' => 'tv',
        'premium' => 'small cinema',
        'superior' => '3D Goggles with 4K sound'
    ],
    'hotel-specific' => [
        'economy' => 'custom-1',
        'basic' => 'custom-2',
        'premium' => 'custom-3',
        'superior' => 'custom-4'
    ],
];


//Date from html//
if (isset($_POST["arrival"])) {

    var_dump($_POST);

    $RoomBooking = $_POST["RoomBooking"];
}

//RoomData from html//

if (isset($_POST["room"])) {

    $RoomBooked = $_POST["Room"];
}







$database = new PDO('sqlite:hotel.sqlite');

