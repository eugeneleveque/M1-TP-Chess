<?php

require_once __DIR__ . '/Piece.php';

use Enum\PieceColor;
use Enum\PieceType;

class King extends Piece
{
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::KING;
    }

    protected function isValidMovementShape(Position $target): bool
    {
        $rowDiff = abs($target->getRow() - $this->position->getRow());
        $colDiff = abs($target->getColumn() - $this->position->getColumn());

        // Le roi se déplace d'une case dans n'importe quelle direction
        if ($rowDiff <= 1 && $colDiff <= 1) {
            return true;
        }

        // Roque : déplacement horizontal de 2 cases sur sa ligne de départ
        $startRow = $this->color === PieceColor::WHITE ? 7 : 0;
        if ($this->position->getRow() === $startRow && $this->position->getColumn() === 4) {
            if ($target->getRow() === $startRow && ($target->getColumn() === 6 || $target->getColumn() === 2)) {
                return true;
            }
        }

        return false;
    }

    public function canMove(Board $board, Position $target): bool
    {
        $rowDiff = abs($target->getRow() - $this->position->getRow());
        $colDiff = abs($target->getColumn() - $this->position->getColumn());

        // Mouvement normal du roi
        if ($rowDiff <= 1 && $colDiff <= 1) {
            return parent::canMove($board, $target);
        }

        // Roque - la forme générale a déjà été validée par isValidMovementShape
        if (!parent::canMove($board, $target)) {
            return false;
        }

        // Le Roi ne doit pas avoir bougé
        if ($this->hasMoved()) {
            return false;
        }

        $startRow = $this->color === PieceColor::WHITE ? 7 : 0;

        // Petit roque (colonne 6)
        if ($target->getColumn() === 6) {
            $rookPos = new Position($startRow, 7);
            $rook = $board->getPieceAt($rookPos);
            if ($rook === null || $rook->getType() !== PieceType::ROOK || $rook->getColor() !== $this->color) {
                return false;
            }
            if ($rook->hasMoved()) {
                return false;
            }
        }
        // Grand roque (colonne 2)
        elseif ($target->getColumn() === 2) {
            $rookPos = new Position($startRow, 0);
            $rook = $board->getPieceAt($rookPos);
            if ($rook === null || $rook->getType() !== PieceType::ROOK || $rook->getColor() !== $this->color) {
                return false;
            }
            if ($rook->hasMoved()) {
                return false;
            }
            // La case b1 (colonne 1) doit également être vide
            $col1Pos = new Position($startRow, 1);
            if ($board->hasPieceAt($col1Pos)) {
                return false;
            }
        } else {
            return false;
        }

        return true;
    }
}
