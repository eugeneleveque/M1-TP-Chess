<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Position.php';
require_once __DIR__ . '/src/Move.php';
require_once __DIR__ . '/src/Board.php';
require_once __DIR__ . '/src/Game.php';
require_once __DIR__ . '/src/Enum/PieceColor.php';
require_once __DIR__ . '/src/Enum/PieceType.php';
require_once __DIR__ . '/src/Factory/PieceFactory.php';
require_once __DIR__ . '/src/Exception/ChessException.php';
require_once __DIR__ . '/src/Exception/InvalidMoveException.php';

use Enum\PieceColor;
use Enum\PieceType;

// Fonction de formatage couleur CLI
function color(string $text, string $colorCode): string {
    return "\033[{$colorCode}m{$text}\033[0m";
}

echo "====================================================\n";
echo "    ♟️  SCRIPT DE TEST DU ROQUE (CASTLING)  ♟️\n";
echo "====================================================\n\n";

// -----------------------------------------------------------------------------
// TEST 1 : Petit Roque Blanc normal
// -----------------------------------------------------------------------------
echo color("TEST 1 : Petit Roque Blanc (aile Roi) libre\n", "1;34");
$game = new Game();
$game->start();
$board = $game->getBoard();

// Libération du passage : on retire le Fou (7:5) et le Cavalier (7:6)
$board->removePieceAt(new Position(7, 5));
$board->removePieceAt(new Position(7, 6));

echo "Plateau initial (sans Fou f1 ni Cavalier g1) :\n";
echo $board->render() . "\n";

try {
    // Tentative de petit roque : Roi e1 (7:4) -> g1 (7:6)
    $game->play(new Move(new Position(7, 4), new Position(7, 6)));
    echo color("✅ SUCCÈS : Le petit roque blanc s'est exécuté sans erreur !\n", "32");
    
    // Vérification des positions
    $king = $board->getPieceAt(new Position(7, 6));
    $rook = $board->getPieceAt(new Position(7, 5));
    
    if ($king !== null && $king->getType() === PieceType::KING && $king->hasMoved()) {
        echo "  - " . color("Roi bien placé en g1 (7:6) et marqué comme ayant bougé.", "32") . "\n";
    } else {
        echo "  - " . color("Erreur sur le placement du Roi !", "31") . "\n";
    }
    
    if ($rook !== null && $rook->getType() === PieceType::ROOK && $rook->hasMoved()) {
        echo "  - " . color("Tour bien placée en f1 (7:5) et marquée comme ayant bougé.", "32") . "\n";
    } else {
        echo "  - " . color("Erreur sur le placement de la Tour !", "31") . "\n";
    }
} catch (ChessException $e) {
    echo color("❌ ÉCHEC : Le roque a été refusé à tort : " . $e->getMessage() . "\n", "31");
}

echo "\nPlateau après roque :\n";
echo $board->render() . "\n";
echo "----------------------------------------------------\n\n";

// -----------------------------------------------------------------------------
// TEST 2 : Grand Roque Noir normal
// -----------------------------------------------------------------------------
echo color("TEST 2 : Grand Roque Noir (aile Dame) libre\n", "1;34");
$game2 = new Game();
$game2->start();
$board2 = $game2->getBoard();

// C'est aux Blancs de jouer en premier, on fait un coup neutre
$game2->play(new Move(new Position(6, 4), new Position(5, 4))); // e3 pour les blancs

// Libération du passage noir : on retire le Fou (0:2), le Cavalier (0:1) et la Dame (0:3)
$board2->removePieceAt(new Position(0, 1));
$board2->removePieceAt(new Position(0, 2));
$board2->removePieceAt(new Position(0, 3));

echo "Plateau initial (sans b8, c8, d8) :\n";
echo $board2->render() . "\n";

try {
    // Tentative de grand roque : Roi e8 (0:4) -> c8 (0:2)
    $game2->play(new Move(new Position(0, 4), new Position(0, 2)));
    echo color("✅ SUCCÈS : Le grand roque noir s'est exécuté sans erreur !\n", "32");
    
    // Vérification des positions
    $king = $board2->getPieceAt(new Position(0, 2));
    $rook = $board2->getPieceAt(new Position(0, 3));
    
    if ($king !== null && $king->getType() === PieceType::KING && $king->hasMoved()) {
        echo "  - " . color("Roi bien placé en c8 (0:2) et marqué comme ayant bougé.", "32") . "\n";
    } else {
        echo "  - " . color("Erreur sur le placement du Roi !", "31") . "\n";
    }
    
    if ($rook !== null && $rook->getType() === PieceType::ROOK && $rook->hasMoved()) {
        echo "  - " . color("Tour bien placée en d8 (0:3) et marquée comme ayant bougé.", "32") . "\n";
    } else {
        echo "  - " . color("Erreur sur le placement de la Tour !", "31") . "\n";
    }
} catch (ChessException $e) {
    echo color("❌ ÉCHEC : Le grand roque noir a été refusé à tort : " . $e->getMessage() . "\n", "31");
}

echo "\nPlateau après roque :\n";
echo $board2->render() . "\n";
echo "----------------------------------------------------\n\n";

// -----------------------------------------------------------------------------
// TEST 3 : Interdiction si le Roi a déjà bougé
// -----------------------------------------------------------------------------
echo color("TEST 3 : Interdiction si le Roi a déjà bougé\n", "1;34");
$game3 = new Game();
$game3->start();
$board3 = $game3->getBoard();

$board3->removePieceAt(new Position(7, 5));
$board3->removePieceAt(new Position(7, 6));

// On déplace manuellement le Roi e1 (7:4) vers f1 (7:5) puis retour en e1 (7:4)
$board3->movePiece(new Position(7, 4), new Position(7, 5));
$board3->movePiece(new Position(7, 5), new Position(7, 4));

try {
    $game3->play(new Move(new Position(7, 4), new Position(7, 6)));
    echo color("❌ ERREUR : Le roque a été accepté alors que le Roi avait déjà bougé !\n", "31");
} catch (InvalidMoveException $e) {
    echo color("✅ SUCCÈS : Le roque a bien été bloqué car le Roi avait déjà bougé : " . $e->getMessage() . "\n", "32");
}
echo "----------------------------------------------------\n\n";

// -----------------------------------------------------------------------------
// TEST 4 : Interdiction si une case de passage est attaquée
// -----------------------------------------------------------------------------
echo color("TEST 4 : Interdiction si une case de passage est attaquée\n", "1;34");
$game4 = new Game();
$game4->start();
$board4 = $game4->getBoard();

$board4->removePieceAt(new Position(7, 5));
$board4->removePieceAt(new Position(7, 6));

// On retire le pion noir f7 (1:5) et le pion blanc f2 (6:5) pour ouvrir entièrement la colonne f
$board4->removePieceAt(new Position(1, 5));
$board4->removePieceAt(new Position(6, 5));
// On place une Tour noire en f3 (5:5) qui contrôle donc la case de passage f1 (7:5)
$factory = new PieceFactory();
$board4->placePiece($factory->create(PieceType::ROOK, PieceColor::BLACK, new Position(5, 5)));

echo "Plateau : Tour noire placée en f3 (5:5), contrôlant f1 (7:5) :\n";
echo $board4->render() . "\n";

try {
    $game4->play(new Move(new Position(7, 4), new Position(7, 6)));
    echo color("❌ ERREUR : Le roque a été accepté alors que la case f1 (7:5) était contrôlée !\n", "31");
} catch (InvalidMoveException $e) {
    echo color("✅ SUCCÈS : Le roque a bien été bloqué en raison d'une case de passage attaquée : " . $e->getMessage() . "\n", "32");
}
echo "====================================================\n";
echo color("                   FIN DES TESTS                    \n", "1;32");
echo "====================================================\n";
