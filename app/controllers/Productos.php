<?php
    class Productos{
        public function Vista(){
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            require BASE_PATH . "/app/Views/catalogo.php";
        }

        public function VistaTabla(){
            require BASE_PATH . '/config/db.php';

            header('Content-Type: application/json');

            try{
                $SentenciaCategorias = "
                    SELECT
                        U.nombre AS nombre_usuario,
                        C.nombre AS categoria,
                        C.descripcion,
                        C.id AS id_categoria,
                        COALESCE(SUM(P.id_categoria), 0) AS total_productos
                    FROM 
                        usuarios U
                    JOIN 
                        categorias C ON U.id = C.id_creador
                    LEFT JOIN 
                        productos P ON U.id = P.id_creador
                    GROUP BY 
                        U.nombre, C.nombre, C.descripcion
                ";
                $prep = $pdo->prepare($SentenciaCategorias);
                $prep->execute();

                $datos = $prep->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($datos);

            }catch(\PDOException $e){
                echo json_encode([]);
            }
        }

        public function AgregarCategoria(){
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            require BASE_PATH . '/config/db.php';

            ob_clean(); 
            header('Content-Type: application/json');

            if($_SERVER['REQUEST_METHOD'] == 'POST'){
                $categoria = $_POST['categoria'];
                $descripcion = $_POST['descripcion'];

                try{
                    $Sentencia = "SELECT * FROM categorias WHERE nombre = :categoria";
                    $consulta = $pdo->prepare($Sentencia);
                    $consulta->execute([
                        'categoria' => $categoria
                    ]);

                    $categorias = $consulta->fetch(PDO::FETCH_ASSOC);
                    
                    if($categorias){
                        echo json_encode([
                            'exito' => false,
                            'error' => 'La categoria ya existe' 
                        ]);
                        exit;
                    }else{
                        $SentenciaAgregar = "INSERT INTO categorias (nombre, descripcion, id_creador) VALUES (:categoria,:descripcion,:id_creador)";
                        $consultaAgregar = $pdo->prepare($SentenciaAgregar);
                        $IdUsuario = $_SESSION['id_usuario'];

                        $consultaAgregar->execute([
                            'categoria' => $categoria,
                            'descripcion' => $descripcion,
                            'id_creador' => $IdUsuario 
                        ]); 

                        if($consultaAgregar){
                            echo json_encode([
                                'exito' => true,
                                'ms' => 'La categoria se ha agregado' 
                            ]);
                            exit;
                        }else{
                           echo json_encode([
                                'exito' => false,
                                'ms' => 'Ocurrio un error al guardar' 
                            ]);
                            exit;
                        }


                    }
                }catch (\PDOException $e){
                    echo json_encode([
                        'exito' => false,
                        'error' => 'Error de BD: ' . $e->getMessage()
                    ]);
                    exit;
                }

            }
        }

        public function EliminarCategoria(){
            require BASE_PATH . '/config/db.php';
            ob_clean(); 
            header('Content-Type: application/json');

            try{
                $json = file_get_contents('php://input');
                $datos = json_decode($json, true);

                $id = $datos['id'] ?? '';

                if($id == ''){
                    echo json_encode([
                        'exito' => false,
                        'ms' => 'No se encontro el id'
                    ]); 
                    return;
                }
                
                $SqlElimanar = "DELETE FROM categorias WHERE id = :id";
                $Sentencia = $pdo->prepare($SqlElimanar);
                $Sentencia->execute([
                    'id' => $id
                ]);

                if($Sentencia){
                    echo json_encode([
                        'exito' => true,
                        'ms' => 'La categoria se elimino exitosamente'
                    ]);
                }else{
                    echo json_encode([
                        'exito' => false,
                        'ms' => 'Error al eliminar la categoria'
                    ]);
                }


            }catch(\PDOException $e){
                echo json_encode([
                    'exito' => false,
                    'ms' => 'Error de BD: ' . $e->getMessage()
                ]);
            }
        }
    }
?>