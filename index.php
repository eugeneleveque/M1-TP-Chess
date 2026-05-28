<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Position.php';
require_once __DIR__ . '/src/Move.php';
require_once __DIR__ . '/src/Board.php';
require_once __DIR__ . '/src/Game.php';
require_once __DIR__ . '/src/Enum/PieceColor.php';
require_once __DIR__ . '/src/Exception/ChessException.php';
require_once __DIR__ . '/src/Exception/NoPieceException.php';
require_once __DIR__ . '/src/Exception/WrongTurnException.php';
require_once __DIR__ . '/src/Exception/InvalidMoveException.php';
require_once __DIR__ . '/src/Exception/OccupiedByAllyException.php';

use Enum\PieceColor;

// ── Helpers ───────────────────────────────────────────────────────────────────

function clearScreen(): void
{
    echo "\033[2J\033[H"; // ANSI clear
}

function printBoard(Game $game): void
{
    $player = $game->getCurrentPlayer()->name === 'WHITE' ? '♔ BLANCS' : '♚ NOIRS';
    echo "\n" . $game->getBoard()->render();

    $whiteCheck = $game->isCheck(PieceColor::WHITE);
    $blackCheck = $game->isCheck(PieceColor::BLACK);
    if ($whiteCheck)
        echo "  ⚠️  Les BLANCS sont en ÉCHEC !\n";
    if ($blackCheck)
        echo "  ⚠️  Les NOIRS sont en ÉCHEC !\n";

    echo "\n  Tour : \033[1m{$player}\033[0m\n";
}

function prompt(string $message): string
{
    echo $message;
    $line = fgets(STDIN);
    return $line === false ? 'quit' : trim($line);
}

function parseInput(string $input): ?array
{
    // On accepte les formats : "6:4 4:4" ou "6 4 4 4"
    $input = trim($input);
    if (preg_match('/^(\d):(\d)\s+(\d):(\d)$/', $input, $m)) {
        return [(int) $m[1], (int) $m[2], (int) $m[3], (int) $m[4]];
    }
    if (preg_match('/^(\d)\s+(\d)\s+(\d)\s+(\d)$/', $input, $m)) {
        return [(int) $m[1], (int) $m[2], (int) $m[3], (int) $m[4]];
    }
    return null;
}

// ── Boot ──────────────────────────────────────────────────────────────────────

$game = new Game();
$game->start();

clearScreen();
echo "╔══════════════════════════════════════╗\n";
echo "║      ♟  JEU D'ÉCHECS EN PHP  ♟      ║\n";
echo "╠══════════════════════════════════════╣\n";
echo "║  Format d'un coup : ligne:col vers   ║\n";
echo "║  ligne:col  (ex: 6:4 4:4)           ║\n";
echo "║  Lignes 0–7, colonnes 0–7           ║\n";
echo "║  Tapez 'quit' pour quitter          ║\n";
echo "╚══════════════════════════════════════╝\n";
echo "\n  Appuyez sur Entrée pour commencer...\n";
fgets(STDIN);

// ── Game loop ─────────────────────────────────────────────────────────────────

$lastMessage = '';

while (true) {
    clearScreen();
    printBoard($game);

    if ($lastMessage !== '') {
        echo "\n  " . $lastMessage . "\n";
        $lastMessage = '';
    }

    $input = prompt("\n  Votre coup (ex: 6:4 4:4) ou 'quit' : ");

    if ($input === 'quit' || $input === 'q') {
        echo "\n  Partie terminée. À bientôt !\n\n";
        break;
    }

    $coords = parseInput($input);
    if ($coords === null) {
        $lastMessage = "❌  Format invalide. Utilisez : ligne:col ligne:col  (ex: 6:4 4:4)";
        continue;
    }

    [$fromRow, $fromCol, $toRow, $toCol] = $coords;

    try {
        $from = new Position($fromRow, $fromCol);
        $to = new Position($toRow, $toCol);
        $game->play(new Move($from, $to));
        $lastMessage = "✅  Coup joué : {$fromRow}:{$fromCol} → {$toRow}:{$toCol}";
    } catch (NoPieceException $e) {
        $lastMessage = "❌  [Aucune pièce] " . $e->getMessage();
    } catch (WrongTurnException $e) {
        $lastMessage = "❌  [Mauvais joueur] " . $e->getMessage();
    } catch (OccupiedByAllyException $e) {
        $lastMessage = "❌  [Case alliée] " . $e->getMessage();
    } catch (InvalidMoveException $e) {
        $lastMessage = "❌  [Coup invalide] " . $e->getMessage();
    } catch (\InvalidArgumentException $e) {
        $lastMessage = "❌  [Position hors plateau] " . $e->getMessage();
    } catch (ChessException $e) {
        $lastMessage = "❌  " . $e->getMessage();
    }
}
