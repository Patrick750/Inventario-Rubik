<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/assets/css/catalogo.css">
    <script src="../public/assets/js/catalogo.js" defer></script>
    <title>Document</title>
</head>
<body>
    <?php
        include_once(__DIR__ .'/layouts/header.php');
    ?>
    <main class="content">
        <img src="../public/assets/img/fondo.png" class="fondo" alt="">
        <div class="tabla-categorias">
            <table class="tabla">
                <thead>
                    <tr>
                        <th colspan="5">
                            <div class="header-content">
                                <h2>Gestion de categorias</h2>
                                <button class="btn-agregar" id="btn-agregar">
                                    <span>+</span> Agregar nueva categoria
                                </button>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="td-img">
                            <img src="ruta/a/tu/imagen.png" alt="Cubo">
                        </td>
                        <td class="td-texto">
                            <strong>Nombre de la categoria</strong>
                        </td>
                        <td class="td-texto">descripcion</td>
                        <td class="td-texto">cantidad por categoria</td>
                        <td class="td-acciones">
                            <div class="acciones-wrapper">
                                <button class="btns btn-editar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white">
                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                    </svg>
                                </button>
                                <button class="btns btn-eliminar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    </tbody>
            </table>
        </div>
    </main>
        <!-- Modal de agregar y editar -->
    <div class="modal-agregar show" id="modal-agregar">
        <div class="content">
            <div class="content-formulario">
                <div class="header-content">
                    <h2>Registro de categorias</h2>
                    <button class="btn-cerrar" id="btn-cerrar">&times;</button>
                </div>
                <form action="" class="formulario">
                    <label for="">
                        Nombre categoria
                        <input type="text" name="categoria" placeholder="Ingresa la nueva categoria">
                    </label>
                    <label for="">
                        Descripcion
                        <textarea name="descripcion" placeholder="Descripcion"></textarea>
                    </label>
                    <a class="registrar" href="">Registrar</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>