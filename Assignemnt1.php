<?php 
// 1

?>
<?php
class Rectangle {
    private $width;
    private $height;

    public function __construct($width = 1, $height = 1) {
        $this->width = $width;
        $this->height = $height;
    }

    public function getWidth() {
        return $this->width;
    }

    public function getHeight() {
        return $this->height;
    }


    public function getArea() {
        return $this->width * $this->height;
    }

    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }
}

$rec1 = new Rectangle();

echo "Rectangle 1: Width=" . $rec1->getWidth() . 
     ", Height=" . $rec1->getHeight() . 
     ", Area=" . $rec1->getArea() . 
     ", Perimeter=" . $rec1->getPerimeter();


// 2

class QuadraticEquation {
    private $a;
    private $b;
    private $c;

    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getA() {
        return $this->a;
    }

    public function getB() {
        return $this->b;
    }

    public function getC() {
        return $this->c;
    }

    public function getDiscriminant() {
        return pow($this->b, 2) - (4 * $this->a * $this->c);
    }

    public function getRoot1() {
        $d = $this->getDiscriminant();
        if ($d < 0) {
            return null; 
        }
        return (-$this->b + sqrt($d)) / (2 * $this->a);
    }

    public function getRoot2() {
        $d = $this->getDiscriminant();
        if ($d < 0) {
            return null;
        }
        return (-$this->b - sqrt($d)) / (2 * $this->a);
    }


    private function br() {
        return (PHP_SAPI === 'cli') ? PHP_EOL : "<br>";
    }

    public function display() {
        $br = $this->br();
        echo "Equation: ax² + bx + c = 0" . $br;
        echo "a = " . $this->getA() . ", b = " . $this->getB() . ", c = " . $this->getC() . $br;
        echo "Discriminant = " . $this->getDiscriminant() . $br;

        if ($this->getDiscriminant() < 0) {
            echo "No real roots." . $br;
        } else {
            echo "Root 1 = " . $this->getRoot1() . $br;
            echo "Root 2 = " . $this->getRoot2() . $br;
        }
    }
}


$eq = new QuadraticEquation(1, -3, 2);
$eq->display();


// 3

class Student {
    private $name;
    private $courses = [];
    private $courseFee = 1450; 

    public function __construct($name) {
        $this->name = $name;
    }

    public function addCourse($courseName) {
        $this->courses[] = $courseName;
    }

    public function removeCourse($courseName) {
        $index = array_search($courseName, $this->courses, true);
        if ($index !== false) {
            unset($this->courses[$index]);
            $this->courses = array_values($this->courses); 
        }
    }

    public function getCourses() {
        return $this->courses;
    }

    public function getTotalFee() {
        return count($this->courses) * $this->courseFee;
    }

    // Di po nagana Line break sa Programiz 
    private function br() {
        return (PHP_SAPI === 'cli') ? PHP_EOL : "<br>";
    }

    public function displayInfo() {
        $br = $this->br();
        echo "Student Name: " . $this->name . $br;
        echo "Enrolled Courses: " . (empty($this->courses) ? "None" : implode(", ", $this->courses)) . $br;
        echo "Total Enrollment Fee: PHP " . $this->getTotalFee() . $br;
    }
}

$student1 = new Student("Andrew Daniel Jamora");
$student1->addCourse("Software Engineering");
$student1->addCourse("Ethics");
$student1->addCourse("ECF");
$student1->removeCourse("ECF");

$student1->displayInfo();
 ?>


