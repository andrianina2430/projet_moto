<?php
use App\Controllers\HomeController;
use App\Controllers\TourneeController;
use App\Controllers\RapportController;
use App\Controllers\PanneController;
use App\Controllers\SalaireController;

Flight::route('GET /', [HomeController::class, 'index']);

Flight::route('GET /tournees',          [TourneeController::class, 'index']);
Flight::route('GET /tournees/nouvelle', [TourneeController::class, 'create']);
Flight::route('POST /tournees',         [TourneeController::class, 'store']);

Flight::route('GET /rapports/liste-journaliere', [RapportController::class, 'listeJournaliere']);
Flight::route('GET /rapports/benefice-moto',     [RapportController::class, 'beneficeMoto']);
Flight::route('GET /rapports/benefice-jour',     [RapportController::class, 'beneficeJour']);
Flight::route('GET /rapports/tournees-rentables', [RapportController::class, 'tourneesRentables']);

Flight::route('GET /pannes',             [PanneController::class, 'index']);
Flight::route('POST /pannes',            [PanneController::class, 'store']);
Flight::route('GET /pannes/disponibles', [PanneController::class, 'disponibles']);
Flight::route('GET /pannes/taux',        [PanneController::class, 'taux']);

Flight::route('GET /salaires',                     [SalaireController::class, 'index']);
Flight::route('GET /parametres',                   [SalaireController::class, 'parametres']);
Flight::route('POST /parametres/taux',             [SalaireController::class, 'storeTaux']);
Flight::route('POST /parametres/versement-minimum', [SalaireController::class, 'storeVersementMinimum']);

Flight::map('notFound', function () {
    Flight::render('erreur', ['message' => 'Page introuvable.'], 'content');
    Flight::render('layout', ['title' => 'Erreur 404']);
});

Flight::map('error', function (Throwable $e) {
    http_response_code(500);
    $detail = $e->getMessage() . ' [' . basename($e->getFile()) . ':' . $e->getLine() . ']';
    Flight::render('erreur', ['message' => $detail], 'content');
    Flight::render('layout', ['title' => 'Erreur 500']);
});