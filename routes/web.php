<?php

    $router->get('/login', 'Usuario@MostrarLogin');
    $router->get('/categorias', 'Productos@Vista');
    $router->post('/login', 'Usuario@Login');

?>