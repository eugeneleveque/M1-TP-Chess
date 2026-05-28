<?php

require_once __DIR__ . '/Position.php';
require_once __DIR__ . '/Piece/Piece.php';
require_once __DIR__ . '/Piece/King.php';
require_once __DIR__ . '/Piece/Queen.php';
require_once __DIR__ . '/Piece/Rook.php';
require_once __DIR__ . '/Piece/Bishop.php';
require_once __DIR__ . '/Piece/Knight.php';
require_once __DIR__ . '/Piece/Pawn.php';
require_once __DIR__ . '/Enum/PieceColor.php';

use Contract\Renderable;
use Enum\PieceColor;

class Board implements Renderable
{
    private array $pieces = [];
    private ?Position $enPassantSquare = null;

    public function getEnPassantSquare(): ?Position
    {
        return $this->enPassantSquare;
    }

    public function setEnPassantSquare(?Position $position): void
    {
        $this->enPassantSquare = $position;
    }

    /**
     * placer une pièce au début ou remplace celle existante
     */
    public function placePiece(Piece $piece): void
    {
        $key = $piece->getPosition()->toKey();
        $this->pieces[$key] = $piece;
    }

    public function getPieceAt(Position $position): ?Piece
    {
        $key = $position->toKey();
        return $this->pieces[$key] ?? null;
    }

    public function hasPieceAt(Position $position): bool
    {
        return isset($this->pieces[$position->toKey()]);
    }

    public function removePieceAt(Position $position): void
    {
        unset($this->pieces[$position->toKey()]);
    }

    /**
     * déplacer une pièce sur l'échiquier (appelée pendant le jeu)
     */
    public function movePiece(Position $from, Position $to): void
    {
        $key = $from->toKey();
        $piece = $this->pieces[$key] ?? null;
        if ($piece === null) {
            return;
        }

        // mettre à jour de la position de départ
        unset($this->pieces[$key]);

        // mettre à jour de la position d'arrivée
        unset($this->pieces[$to->toKey()]);

        // mettre à jour la position de la pièce
        $piece->setPosition($to);

        // placer la pièce à une nouvelle position
        $this->pieces[$to->toKey()] = $piece;
    }

    /**
     * Vérifier si toutes les cases intermédiaires entre $from et $to sont vides.
     * Seulement appeler pour les pièces coulissantes (Rook, Bishop, Queen).
     */
    public function isPathClear(Position $from, Position $to): bool
    {
        $rowDiff = $to->getRow() - $from->getRow();
        $colDiff = $to->getColumn() - $from->getColumn();

        $rowStep = $rowDiff === 0 ? 0 : ($rowDiff > 0 ? 1 : -1);
        $colStep = $colDiff === 0 ? 0 : ($colDiff > 0 ? 1 : -1);

        $row = $from->getRow() + $rowStep;
        $col = $from->getColumn() + $colStep;

        while ($row !== $to->getRow() || $col !== $to->getColumn()) {
            $intermediate = new Position($row, $col);
            if ($this->hasPieceAt($intermediate)) {
                return false;
            }
            $row += $rowStep;
            $col += $colStep;
        }

        return true;
    }

    public function getPieces(): array
    {
        return array_values($this->pieces);
    }

    public function getKingPosition(PieceColor $color): ?Position
    {
        foreach ($this->pieces as $piece) {
            if ($piece->getColor() === $color && $piece->getType() === \Enum\PieceType::KING) {
                return $piece->getPosition();
            }
        }
        return null;
    }

    public function render(): string
    {
        $output = "  a b c d e f g h\n";
        for ($row = 0; $row <= 7; $row++) {
            $output .= (8 - $row) . ' ';
            for ($col = 0; $col <= 7; $col++) {
                $pos = new Position($row, $col);
                $piece = $this->getPieceAt($pos);
                $output .= ($piece !== null ? $piece->render() : '.') . ' ';
            }
            $output .= (8 - $row) . "\n";
        }
        $output .= "  a b c d e f g h\n";
        return $output;
    }
}
