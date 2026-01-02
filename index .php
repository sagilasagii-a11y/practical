<?php
class Vehicle
{
    //can be access outside the class
    public $make;
    public $model;
    //can be access inside the class and by inheriting classes / encapsulation
    protected $speed;

    public function __construct($make, $model, )
    {
        $this->make = $make;
        $this->model = $model;
        $this->speed = 0;
    }
    // Getter for speed
    public function getSpeed()
    {
        return $this->speed;
    }

    // Setter for speed
    public function setSpeed($speed)
    {
        $this->speed = $speed;
    }

    public function move()

    {
        return "The vehicle is moving at a speed of " . $this->speed . " km/h.";
    }
}

class Car extends Vehicle
{
    public $fuelType;

    public function __construct($make, $model, $fuelType)
    {
        parent::__construct($make, $model);
        $this->fuelType = $fuelType;
    }
    //simple overriding
    public function move()
    {
        return "The car is moving at a speed of " . $this->getSpeed() . " km/h.";
    }

    //overriding with parent::
    public function moveWithParent()
    {
        $parent = parent::move();

        //Extend parent behavior
        return $parent . " The car is also running on " . $this->fuelType . ".";
    }
}

/*$vehicle = new Vehicle("Civic", "Honda");
$vehicle->setSpeed(100);
echo $vehicle->move() . "<br>";*/

$car = new Car("Toyota", "Corolla", "Petrol");

$car->setSpeed(120);
//Simple overriding
echo $car->move() . "<br>";

//Overriding with parent::
echo $car->moveWithParent() . "<br>";

?>