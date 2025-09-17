<?php

namespace App\Models;

class Sensor
{
    // Properti untuk menyimpan nilai suhu & kelembaban
    public $suhu;
    public $kelembaban;

    // Constructor, otomatis dijalankan saat class dipanggil
    public function __construct($suhu, $kelembaban)
    {
        $this->suhu = $suhu;
        $this->kelembaban = $kelembaban;
    }

    // Method status suhu
    public function statusSuhu()
    {
        if ($this->suhu > 30) {
            return "Panas";
        } elseif ($this->suhu < 20) {
            return "Dingin";
        } else {
            return "Normal";
        }
    }

    // Method status kelembaban
    public function statusKelembaban()
    {
        if ($this->kelembaban > 70) {
            return "Lembab";
        } elseif ($this->kelembaban < 40) {
            return "Kering";
        } else {
            return "Normal";
        }
    }

    // Latihan: method tambahan
    public function statusLingkungan()
    {
        if ($this->suhu >= 20 && $this->suhu <= 30 && $this->kelembaban >= 40 && $this->kelembaban <= 70) {
            return "Nyaman";
        } else {
            return "Tidak Nyaman";
        }
    }
}
