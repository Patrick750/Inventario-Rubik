<?php
    
    class Usuario{
        function MostrarLogin(){
            require BASE_PATH . "/app/Views/login.php";
        }
        
        function Login(){
            session_start();
            $pdo = require BASE_PATH . '/config/db.php';
            if($_SERVER['REQUEST_METHOD'] == 'POST'){
                $correo = $_POST['correo'];
                try{
                    $Sentencia = "SELECT * FROM usuarios WHERE correo = :correo";
                    $consulta = $pdo->prepare($Sentencia);
                    $consulta->execute(['correo' => $correo]);

                    $usuario = $consulta->fetch();
                    if($usuario){

                        $contraseña = $_POST['contraseña'];
                        if($usuario && $usuario['contrasena'] == $contraseña){
                            $_SESSION['nombre'] = $usuario['nombre'];
                            $_SESSION['apellido'] = $usuario['apellido'];
                            $_SESSION['documento'] = $usuario['documento'];
                            $_SESSION['correo'] = $usuario['correo'];
                            $_SESSION['rol'] = $usuario['id_rol'];
                            $_SESSION['logueado'] = true;
                            
                            echo json_encode([
                                'exito' => true,
                                'ruta' =>  '/categorias'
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