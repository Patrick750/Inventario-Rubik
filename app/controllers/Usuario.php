<?php
    
    class Usuario{
        function MostrarLogin(){
            require BASE_PATH . "/app/Views/login.php";
        }
        
        function Login(){
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            require BASE_PATH . '/config/db.php';

            ob_clean(); 
            header('Content-Type: application/json');
            
            if($_SERVER['REQUEST_METHOD'] == 'POST'){
                $correo = $_POST['correo'] ?? '';
                $contraseña = $_POST['contraseña'] ?? '';
                
                try{
                    $Sentencia = "SELECT * FROM usuarios WHERE correo = :correo";
                    $consulta = $pdo->prepare($Sentencia);
                    $consulta->execute(['correo' => $correo]);

                    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);
                    if($usuario){

                        if($usuario && $usuario['contraseña'] == $contraseña){
                            $_SESSION['nombre'] = $usuario['nombre'];
                            $_SESSION['apellido'] = $usuario['apellido'];
                            $_SESSION['documento'] = $usuario['documento'];
                            $_SESSION['correo'] = $usuario['correo'];
                            $_SESSION['rol'] = $usuario['id_rol'];
                            $_SESSION['id_usuario'] = $usuario['id'];
                            $_SESSION['logueado'] = true;

                            echo json_encode([
                                'exito' => true,
                                'ruta' =>  BASE_URL . '/categorias'
                            ]);
                            exit;
                        }else{
                            echo json_encode([
                                'exito' => false,
                                'error' => 'Credenciales incorrectas'
                            ]);
                            exit;
                        }
                    }else{
                        echo json_encode([
                            'exito' => false,
                            'error' => 'El usuario no existe'
                        ]);
                        exit;
                    }
                }catch (\PDOException $e){
                        echo json_encode([
                            'exito' => false,
                            'error' => 'Error: ' . $e
                        ]);
                        exit;
                }
            }else{
                require BASE_PATH . "/app/Views/login.php";
            }
        }
    }

?>  