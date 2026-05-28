<?php

require_once __DIR__ . '/Piece.php';

use Enum\PieceColor;
use Enum\PieceType;

class Rook extends Piece
{
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::ROOK;
    }

    protected function isValidMovementShape(Position $target): bool
    {
        // La tour se déplace horizontalement ou verticalement
        $isRow = $target->getRow() === $this->position->getRow();
        $isColumn = $target->getColumn() === $this->position->getColumn();

        return $isRow || $isColumn;
    }
}
