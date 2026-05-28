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

use Enum\PieceColor;
use Enum\PieceType;

// Fonction de formatage couleur CLI
function color(string $text, string $colorCode): string {
    return "\033[{$colorCode}m{$text}\033[0m";
}

echo "====================================================\n";
echo "    👑  SCRIPT DE TEST DE LA PROMOTION (PAWN)  👑\n";
echo "====================================================\n\n";

// -----------------------------------------------------------------------------
// TEST 1 : Promotion automatique d'un Pion Blanc en Dame (Queen)
// -----------------------------------------------------------------------------
echo color("TEST 1 : Promotion automatique blanche (Reine par défaut)\n", "1;34");
$game = new Game();
$game->start();
$board = $game->getBoard();
$factory = new PieceFactory();

// Vider la case e8 (0:4) pour que le pion blanc puisse s'y déplacer
$board->removePieceAt(new Position(0, 4));

// Placer un pion blanc en e7 (1:4)
$pawn = $factory->create(PieceType::PAWN, PieceColor::WHITE, new Position(1, 4));
$board->placePiece($pawn);

echo "Plateau avant promotion du Pion Blanc en e7 (1:4) :\n";
echo $board->render() . "\n";

try {
    // Le pion avance en e8 (0:4)
    $game->play(new Move(new Position(1, 4), new Position(0, 4)));
    echo color("✅ SUCCÈS : Le pion blanc s'est déplacé sur la dernière rangée !\n", "32");
    
    // Vérifier la pièce en e8 (0:4)
    $promoted = $board->getPieceAt(new Position(0, 4));
    if ($promoted !== null && $promoted->getType() === PieceType::QUEEN && $promoted->getColor() === PieceColor::WHITE) {
        echo "  - " . color("Le pion s'est correctement promu en DAME (Reine) !", "32") . "\n";
    } else {
        echo "  - " . color("Erreur : La pièce promue n'est pas une Dame !", "31") . "\n";
    }
} catch (ChessException $e) {
    echo color("❌ ÉCHEC : Le mouvement de promotion a été refusé : " . $e->getMessage() . "\n", "31");
}

echo "\nPlateau après promotion en Dame (Q) :\n";
echo $board->render() . "\n";
echo "----------------------------------------------------\n\n";

// -----------------------------------------------------------------------------
// TEST 2 : Promotion spécifique d'un Pion Noir en Cavalier (Knight)
// -----------------------------------------------------------------------------
echo color("TEST 2 : Promotion spécifique noire (Cavalier / Knight)\n", "1;34");
$game2 = new Game();
$game2->start();
$board2 = $game2->getBoard();

// C'est aux Blancs de jouer en premier, on fait un coup blanc neutre
$game2->play(new Move(new Position(6, 4), new Position(5, 4))); // e3 pour les blancs

// Vider la case b1 (7:1) pour le pion noir
$board2->removePieceAt(new Position(7, 1));

// Placer un pion noir en b2 (6:1)
$pawnBlack = $factory->create(PieceType::PAWN, PieceColor::BLACK, new Position(6, 1));
$board2->placePiece($pawnBlack);

echo "Plateau avant promotion du Pion Noir en b2 (6:1) :\n";
echo $board2->render() . "\n";

try {
    // Le pion avance en b1 (7:1) et demande une promotion en CAVALIER
    $game2->play(new Move(new Position(6, 1), new Position(7, 1), PieceType::KNIGHT));
    echo color("✅ SUCCÈS : Le pion noir s'est déplacé sur la dernière rangée !\n", "32");
    
    // Vérifier la pièce en b1 (7:1)
    $promoted = $board2->getPieceAt(new Position(7, 1));
    if ($promoted !== null && $promoted->getType() === PieceType::KNIGHT && $promoted->getColor() === PieceColor::BLACK) {
        echo "  - " . color("Le pion s'est correctement promu en CAVALIER (Knight) !", "32") . "\n";
        
        // C'est le tour des Blancs, jouons un coup neutre blanc pour pouvoir tester le Cavalier noir
        $game2->play(new Move(new Position(5, 4), new Position(4, 4)));
        
        // Le Cavalier noir nouvellement promu en b1 (7:1) doit pouvoir bouger en L, par exemple en c3 (5:2)
        $game2->play(new Move(new Position(7, 1), new Position(5, 2)));
        echo "  - " . color("Le Cavalier noir promu a pu effectuer un déplacement valide en L vers c3 !", "32") . "\n";
    } else {
        echo "  - " . color("Erreur : La pièce promue n'est pas un Cavalier !", "31") . "\n";
    }
} catch (ChessException $e) {
    echo color("❌ ÉCHEC : La promotion ou le mouvement du Cavalier a été refusé : " . $e->getMessage() . "\n", "31");
}

echo "\nPlateau final après promotion en Cavalier (n) et déplacement :\n";
echo $board2->render() . "\n";
echo "====================================================\n";
echo color("                   FIN DES TESTS                    \n", "1;32");
echo "====================================================\n";
