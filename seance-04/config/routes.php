<?php
use App\Controller\AccueilController;
use App\Controller\EquipementController;
use App\Controller\PretController;

return [
    ['GET',  '#^/$#',                   [AccueilController::class,    'index']],
    ['GET',  '#^/equipements$#',        [EquipementController::class, 'liste']],
    ['GET',  '#^/equipements/(\d+)$#',  [EquipementController::class, 'detail']],
    ['GET',  '#^/prets/nouveau$#',      [PretController::class,       'formulaire']],
    ['POST', '#^/prets/nouveau$#',      [PretController::class,       'enregistrer']],
    ['POST', '#^/prets/(\d+)/retour$#', [PretController::class,       'retour']],
];