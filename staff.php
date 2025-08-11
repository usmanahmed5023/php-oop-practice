<?php
spl_autoload_register(function($className){
    $file =$className . '.php';
    if(file_exists($file)){
        require $file;
    }
});
class Staff {
    public function __construct() {
        echo "Staff class loaded!<br>";
        $student = new Student(); 
        }
}
$staff = new Staff();
$teacher = new Teacher();
$teacher->teach();
?>