<!-- 1. inside the class -->

<?php
// class Fruit {
//   public $name;
//   function set_name($name) {
//     $this->name = $name;
//   }
// }
// $apple = new Fruit();
// $apple->set_name("Apple");

// echo $apple->name;
class Fruit {
  public $name;
}
$apple = new Fruit();
$apple->name = "Apple";

echo $apple->name;
?>
