<?php
    class Productos{
        public function Vista(){
            if(empty($_SESSION['logueado']) || $_SESSION['logueado'] !== true){
                header('Location: '. BASE_URL .'/login');
                exit();
            }
            require BASE_URL . "/categorias";   
        }

        public function AgregarCategoria(){
            
        }
    }
?>