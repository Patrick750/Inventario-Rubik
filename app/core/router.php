<?php 
    class Router {
        public $lista_urls = [];

        public function get($uri, $controller){
            $this->lista_urls['GET'][$uri] = $controller; 
        }
        public function post($uri, $controller){
            $this->lista_urls['POST'][$uri] = $controller; 
        }

        #busca y carga las vistas
        public function path($uri, $method){

            $RutaBase = dirname($_SERVER['SCRIPT_NAME']);
            if(strpos($uri, $RutaBase) === 0){
                $uri = substr($uri, strlen($RutaBase));
            }

            if($uri === '' || $uri === false){ 
                $uri = '/';
            }

            if(strpos($uri, '?') !== false){
                $uri = substr($uri, 0, strpos($uri, '?'));
            }

            if(array_key_exists($uri, $this->lista_urls[$method])){
                $ruta = $this->lista_urls[$method][$uri];
                $this->LlamarRuta($ruta);       
            }else{
                echo "<script>404 Pagina no encontrada</script>";
            }
        } 

        protected function LlamarRuta($ruta){
            list($controler, $method) = explode('@', $ruta);

            require_once BASE_PATH . "/app/controllers/$controler.php";
            $app = new $controler();    
            $app->$method();
        }
    }
?>