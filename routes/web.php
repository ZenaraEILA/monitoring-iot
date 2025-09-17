<?php

use Illuminate\Support\Facades\Route;
use App\Models\Sensor;

Route::get('/', function () {
    // Ubah suhu & kelembaban sesuai kebutuhan
    $sensor = new Sensor(25, 45);

    return view('dashboard', [
        'sensor' => $sensor
    ]);
});
