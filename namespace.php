<?php

namespace test01;

require_once('autoload.php');

use test01\MyClass;

class example {
    public function __construct() {
        echo "Creating an instance of MyClass<br>";
        $obj = new MyClass();
    }
}
$exm=new example();
?>
