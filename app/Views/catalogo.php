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
    <script>
        const BASE_URL = "<?= BASE_URL ?>";
    </script>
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
                                <button 
                                    class="btn-agregar"
                                    id="btn-agregar"
                                    data-action="agregar">
                                    <span>+</span> Agregar nueva categoria
                                </button>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="contenido-tabla"></tbody>
            </table>
        </div>
    </main>
        <!-- Modal de agregar y editar -->
    <div class="modal-agregar" id="modal-agregar">
        <div class="content">
            <div class="content-formulario"  id="content-formulario">
                <div class="header-content">
                    <h2>Registro de categorias</h2>
                    <button class="btn-cerrar" id="btn-cerrar-registro">&times;</button>
                </div>
                <form action="<?= BASE_URL ?>/categorias" class="formulario" id="formulario" method="POST">
                    <label>
                        Nombre categoria
                        <input type="text" name="categoria" placeholder="Ingresa la nueva categoria">
                    </label>
                    <label>
                        Descripcion
                        <textarea name="descripcion" placeholder="Descripcion"></textarea>
                    </label>
                    <button class="registrar" type="submit">Registrar</button>
                    <div class="panel_error" id="panel_error"></div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal-eliminar" id="modal-eliminar">
        <div class="content">
            <div class="content-formulario">
                <div class="header-content">
                    <h2>Eliminar categoria</h2>
                    <button class="btn-cerrar" id="btn-cerrar-eliminar">&times;</button>
                </div>
                <p>Deceas eliminar la categoria "fghjk"</p>
                <div class="botones">
                    <button class="cancelar" id="cancelar">Cancelar</button>
                    <button class="eliminar" id="eliminar">Eliminar</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>