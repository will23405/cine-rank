<?php

define('DB_HOST', '127.0.0.1'); // Trocado 'localhost' por '127.0.0.1'
define('DB_PORT', '3307');      // Nova porta configurada no XAMPP
define('DB_NAME', 'crud_pokemon');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getConexao(): PDO {
    // Adicionado o ";port=" . DB_PORT no meio da linha do $dsn abaixo
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    $opcoes = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, DB_USER, DB_PASS, $opcoes);
}
