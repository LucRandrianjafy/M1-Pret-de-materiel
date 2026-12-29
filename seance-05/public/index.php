<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');
Flight::set('flight.log_errors', true);

Flight::map('error', function (Throwable $exception): void {
    error_log((string) $exception);
    erreur(500, 'Une erreur est survenue. Veuillez réessayer plus tard.');
});

require RACINE . '/config/routes.php';

Flight::start();