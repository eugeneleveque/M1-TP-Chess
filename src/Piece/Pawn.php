<?php

require_once __DIR__ . '/Piece.php';

use Enum\PieceColor;
use Enum\PieceType;

class Pawn extends Piece
{
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::PAWN;
    }

    protected function isValidMovementShape(Position $target): bool
    {
        $fromRow = $this->position->getRow();
        $fromCol = $this->position->getColumn();
        $toRow = $target->getRow();
        $toCol = $target->getColumn();

        // La direction change selon la couleur du pion
        $direction = $this->color === PieceColor::WHITE ? -1 : 1;
        $startRow = $this->color === PieceColor::WHITE ? 6 : 1;

        $rowDiff = $toRow - $fromRow;
        $colDiff = abs($toCol - $fromCol);

        // Capture en diagonale: géré séparément dans canMove via canCapture override
        if ($colDiff === 1 && $rowDiff === $direction) {
            // Valide diagonale – mais le parent canMove appellera toujours canCapture,
            // qui garantit la présence d'un ennemi; nous approuvons simplement la forme ici.
            return true;
        }

        // Mouvement en avant: doit rester dans la même colonne
        if ($colDiff !== 0) {
            return false;
        }

        // Un pas en avant
        if ($rowDiff === $direction) {
            return true;
        }

        // Deux pas en avant depuis la ligne de départ
        if ($rowDiff === 2 * $direction && $fromRow === $startRow) {
            return true;
        }

        return false;
    }

    /**
     * Remplace canCapture pour qu'un pion sur une case de capture diagonale
     * ne soit autorisé que s'il y a réellement un ennemi à cet endroit (ne peut pas avancer en diagonale vide).
     * Pour les mouvements droits, la case doit être vide.
     */
    protected function canCapture(Board $board, Position $target): bool
    {
        $fromCol = $this->position->getColumn();
        $toCol = $target->getColumn();
        $colDiff = abs($toCol - $fromCol);

        $pieceAtTarget = $board->getPieceAt($target);

        if ($colDiff === 1) {
            // Diagonale : requiert une pièce ennemie OU la case de prise en passant active
            if ($pieceAtTarget !== null && $pieceAtTarget->getColor() !== $this->color) {
                return true;
            }
            $enPassant = $board->getEnPassantSquare();
            if ($enPassant !== null && $enPassant->equals($target)) {
                return true;
            }
            return false;
        }

        // Mouvement droit - la case doit être vide
        return $pieceAtTarget === null;
    }
}
