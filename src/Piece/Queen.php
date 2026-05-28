<?php

require_once __DIR__ . '/Piece.php';

use Enum\PieceColor;
use Enum\PieceType;

class Queen extends Piece
{
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::QUEEN;
    }

    protected function isValidMovementShape(Position $target): bool
    {
        $rowDiff = abs($target->getRow() - $this->position->getRow());
        $colDiff = abs($target->getColumn() - $this->position->getColumn());

        // La dame se déplace horizontalement, verticalement ou en diagonale
        $isRow = $target->getRow() === $this->position->getRow();
        $isColumn = $target->getColumn() === $this->position->getColumn();
        $isDiagonal = $rowDiff === $colDiff;

        return $isRow || $isColumn || $isDiagonal;
    }
}
