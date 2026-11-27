
<?php

// CLASS PARENT
class Clothes {

    public $brand;
    protected $color;
    private $price;

    public function __construct($brand, $color, $price) {
        $this->brand = $brand;
        $this->color = $color;
        $this->price = $price;
    }

    public function getPrice() {
        return $this->price;
    }

    public function getColor() {
        return $this->color;
    }
}

// CHILD CLASS JACKET
class Jacket extends Clothes {

    public function tampilkan() {
        echo "<h3>Jacket</h3>";
        echo "Brand: " . $this->brand . "<br>";
        echo "Warna: " . $this->color . "<br>";
        echo "Harga: Rp " . $this->getPrice() . "<br>";
    }
}

// CHILD CLASS T-SHIRT
class TShirt extends Clothes {

    public function tampilkan() {
        echo "<h3>T-Shirt</h3>";
        echo "Brand: " . $this->brand . "<br>";
        echo "Warna: " . $this->color . "<br>";
        echo "Harga: Rp " . $this->getPrice() . "<br>";
    }
}

// CHILD CLASS PANTS
class Pants extends Clothes {

    public function tampilkan() {
        echo "<h3>Pants</h3>";
        echo "Brand: " . $this->brand . "<br>";
        echo "Warna: " . $this->color . "<br>";
        echo "Harga: Rp " . $this->getPrice() . "<br>";
    }
}

// OBJECT
$jacket = new Jacket("Nike", "Hitam", 350000);
$tshirt = new TShirt("Adidas", "Putih", 150000);
$pants = new Pants("Levis", "Biru", 250000);

// OUTPUT
$jacket->tampilkan();
$tshirt->tampilkan();
$pants->tampilkan();

?>
