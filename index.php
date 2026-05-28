<?php

require_once __DIR__ . '/vendor/autoload.php';

use Chess\Src\Game;
use Chess\Src\Move;
use Chess\Src\Position;
use Chess\Src\Exception\ChessException;

$game = new Game();
$game->start();

echo "=== Plateau initial ===\n";
echo $game->getBoard()->render();

echo "\nJoueur courant : " . $game->getCurrentPlayer()->name . "\n\n";

try {
    $game->play(new Move(new Position(6, 4), new Position(4, 4)));
    echo "Blanc joue : e2 → e4\n";
} catch (ChessException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}

try {
    $game->play(new Move(new Position(1, 4), new Position(3, 4)));
    echo "Noir joue : e7 → e5\n";
} catch (ChessException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}

try {
    $game->play(new Move(new Position(7, 6), new Position(5, 5)));
    echo "Blanc joue : Ng1 → f3\n";
} catch (ChessException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}

echo "\n=== Plateau après 3 coups ===\n";
echo $game->getBoard()->render();

echo "\nBlanc en échec ? " . ($game->isCheck(\Chess\Src\Enum\PieceColor::WHITE) ? "Oui" : "Non") . "\n";
echo "Noir en échec ? " . ($game->isCheck(\Chess\Src\Enum\PieceColor::BLACK) ? "Oui" : "Non") . "\n";

echo "\n=== Test du roque ===\n";

// Noir joue n'importe quoi pour passer le tour
try {
    $game->play(new Move(new Position(0, 6), new Position(2, 5)));
    echo "Noir joue : cavalier\n";
} catch (ChessException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}

// Blanc dégage le fou en (7,5)
try {
    $game->play(new Move(new Position(7, 5), new Position(5, 3)));
    echo "Blanc joue : fou dégagé\n";
} catch (ChessException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}

// Noir joue n'importe quoi pour passer le tour
try {
    $game->play(new Move(new Position(0, 1), new Position(2, 2)));
    echo "Noir joue : cavalier\n";
} catch (ChessException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}

// Blanc petit roque : roi (7,4) → (7,6)
try {
    $game->play(new Move(new Position(7, 4), new Position(7, 6)));
    echo "Blanc roque (petit roque) !\n";
} catch (ChessException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}

echo "\n=== Plateau après le roque ===\n";
echo $game->getBoard()->render();

echo "\n=== Test de la promotion ===\n";

// Nouvelle partie pour tester la promotion
$game2 = new Game();
$game2->start();

// On place un pion blanc directement en ligne 1 pour simuler qu'il est presque arrivé
// Séquence : pion blanc avance de (6,0) → (4,0) → (3,0) noir passe → (2,0) → (1,0) noir passe → (0,0) promotion

$moves = [
    [new Position(6, 0), new Position(4, 0), "Blanc : pion a2 → a4"],
    [new Position(1, 1), new Position(2, 1), "Noir : pion b7 → b6"],
    [new Position(4, 0), new Position(3, 0), "Blanc : pion a4 → a3... non a4→a3"],
    [new Position(2, 1), new Position(3, 1), "Noir : pion b6 → b5"],
    [new Position(3, 0), new Position(2, 0), "Blanc : pion → a2"],
    [new Position(3, 1), new Position(4, 1), "Noir : pion b5 → b4"],
    [new Position(2, 0), new Position(1, 0), "Blanc : pion → a1... ligne 1"],
    [new Position(4, 1), new Position(5, 1), "Noir : pion b4 → b3... non"],
    [new Position(1, 0), new Position(0, 0), "Blanc : pion → PROMOTION !"],
];

foreach ($moves as [$from, $to, $label]) {
    try {
        $game2->play(new Move($from, $to));
        echo $label . "\n";
    } catch (ChessException $e) {
        echo "Erreur : " . $e->getMessage() . "\n";
    }
}

echo "\n=== Plateau après promotion ===\n";
echo $game2->getBoard()->render();
echo "(la case 0:0 doit afficher Q et non P)\n";

echo "\n=== Test des erreurs métier ===\n";

try {
    $game->play(new Move(new Position(7, 0), new Position(6, 0)));
    echo "Tour blanche déplacée\n";
} catch (ChessException $e) {
    echo get_class($e) . " : " . $e->getMessage() . "\n";
}

try {
    $game->play(new Move(new Position(4, 0), new Position(3, 0)));
    echo "Coup joué\n";
} catch (ChessException $e) {
    echo get_class($e) . " : " . $e->getMessage() . "\n";
}
