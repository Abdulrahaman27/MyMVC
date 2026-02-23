<?php 
class Controller {
    public function loadView($view, $data = []){
        foreach ($data as $key => $value) {
            $$key = $value;
        }

        require_once(__DIR__ . '/../view/' . $view . '.php');
    }
}

?>