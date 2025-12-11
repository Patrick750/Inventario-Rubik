<?php

    $router->get('/login', 'Usuario@MostrarLogin');
    $router->post('/login', 'Usuario@Login');
    $router->post('/categorias', 'Productos@AgregarCategoria');
    $router->get('/categorias', 'Productos@Vista');
    $router->get('/api/categorias', 'Productos@VistaTabla');
    $router->post('/eliminar/categorias', 'Productos@EliminarCategoria');
?>