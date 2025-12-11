<?php
//jadi kelas Controller ini adalah kelas utama dan semua file yg akan di
//buat di folder controllers akan extend ke class Controller ini
class Controller {
    public function view($view, $data = [])
    {
     require_once '../app/views/' . $view. '.php';
    }

      public function model($model)
    {
        require_once '../app/models/' . $model . '.php';
        return new $model;
    }
}

  

?>

