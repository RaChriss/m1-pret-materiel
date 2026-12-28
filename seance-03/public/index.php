<?php
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/prets.php';
require __DIR__ . '/../src/actions.php';
require __DIR__ . '/../src/router.php';

// Executee a la fin du script, meme apres un exit
register_shutdown_function(function (): void {
    $ligne = sprintf(
        "%s %s %s %d\n",
        date('Y-m-d H:i:s'),
        $_SERVER['REQUEST_METHOD'],
        chemin_courant(),
        http_response_code()
    );
    file_put_contents(RACINE . '/data/acces.log', $ligne, FILE_APPEND | LOCK_EX);
});

$routes = require __DIR__ . '/../src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);