<?php

class App {
    //buat properti
    protected $controller = 'Dashboard';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this-> parseURL();
        // var_dump($url);

        //controller
        if(isset($url[0]) && file_exists('../app/controllers/' . $url[0] . '.php'))

        {
            $this->controller = $url [0];
            unset($url[0]);
        }
        require_once '../app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        //method
        if(isset($url[1])) {
            if(method_exists($this->controller, $url[1])){
                $this->method = $url[1];
                unset($url[1]);

            }
        }

        //params
        if( !empty($url) ){
            $this->params = array_values($url);
        }

        //jalankan controller dan method, serta kirimkan params
        //jika ada

        call_user_func_array([$this->controller, $this->method], $this->params);
    }
    public function parseURL()
{
    if(isset($_GET['url'])){  //cek apakah ada parameter URL bernama url
        $url = rtrim($_GET['url'], '/'); //rtrim untuk menghapus (menghapus tanda slash)
        $url = filter_var($url, FILTER_SANITIZE_URL); //supaya url besoh dari karakter karakter aneh
        $url = explode('/', $url); // explode untuk memecahkan url, sehingga string2nya beribah menjadi array
        return $url;
    }
}
}


?>


