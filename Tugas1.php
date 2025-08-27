<?php
// Class utama untuk konversi suhu
class TemperatureConverter {
    private $value;   // nilai suhu
    private $scale;   // skala suhu (C, F, K)

    public function __construct($value, $scale) {
        $this->value = $value;
        $this->scale = strtoupper($scale); // biar konsisten huruf besar
    }

    // Konversi ke Celsius
    public function toCelsius() {
        switch($this->scale) {
            case "C":
                return $this->value;
            case "F":
                return ($this->value - 32) * 5/9;
            case "K":
                return $this->value - 273.15;
            default:
                throw new Exception("Skala tidak dikenali");
        }
    }

    // Konversi ke Fahrenheit
    public function toFahrenheit() {
        switch($this->scale) {
            case "C":
                return ($this->value * 9/5) + 32;
            case "F":
                return $this->value;
            case "K":
                return ($this->value - 273.15) * 9/5 + 32;
            default:
                throw new Exception("Skala tidak dikenali");
        }
    }

    // Konversi ke Kelvin
    public function toKelvin() {
        switch($this->scale) {
            case "C":
                return $this->value + 273.15;
            case "F":
                return ($this->value - 32) * 5/9 + 273.15;
            case "K":
                return $this->value;
            default:
                throw new Exception("Skala tidak dikenali");
        }
    }

    // Menampilkan semua hasil konversi
    public function showConversion() {
        echo "Input : {$this->value} {$this->scale}<br>";
        echo "Celsius : " . $this->toCelsius() . " °C<br>";
        echo "Fahrenheit : " . $this->toFahrenheit() . " °F<br>";
        echo "Kelvin : " . $this->toKelvin() . " K<br>";
    }
}

// ==== Contoh penggunaan ====

// Input suhu 100 Celsius
$temp1 = new TemperatureConverter(100, "C");
$temp1->showConversion();

echo "<hr>";

// Input suhu 212 Fahrenheit
$temp2 = new TemperatureConverter(212, "F");
$temp2->showConversion();

echo "<hr>";

// Input suhu 300 Kelvin
$temp3 = new TemperatureConverter(300, "K");
$temp3->showConversion();

?>
