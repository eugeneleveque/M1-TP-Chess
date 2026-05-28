<?php

require_once __DIR__ . '/../Contract/Renderable.php';
require_once __DIR__ . '/../Enum/PieceColor.php';
require_once __DIR__ . '/../Enum/PieceType.php';
require_once __DIR__ . '/../Position.php';

use Contract\Renderable;
use Enum\PieceColor;
use Enum\PieceType;

abstract class Piece implements Renderable
{
    protected PieceColor $color;
    protected Position $position;
    protected PieceType $type;

    protected bool $hasMoved = false;

    public function __construct(PieceColor $color, Position $position)
    {
        $this->color = $color;
        $this->position = $position;
    }

    public function getColor(): PieceColor
    {
        return $this->color;
    }

    public function getPosition(): Position
    {
        return $this->position;
    }

    public function setPosition(Position $position): void
    {
        $this->position = $position;
        $this->hasMoved = true;
    }

    public function hasMoved(): bool
    {
        return $this->hasMoved;
    }

    public function setHasMoved(bool $hasMoved): void
    {
        $this->hasMoved = $hasMoved;
    }

    public function getType(): PieceType
    {
        return $this->type;
    }

    public function render(): string
    {
        $symbols = [
            PieceType::KING->name => ['WHITE' => 'K', 'BLACK' => 'k'],
            PieceType::QUEEN->name => ['WHITE' => 'Q', 'BLACK' => 'q'],
            PieceType::ROOK->name => ['WHITE' => 'R', 'BLACK' => 'r'],
            PieceType::BISHOP->name => ['WHITE' => 'B', 'BLACK' => 'b'],
            PieceType::KNIGHT->name => ['WHITE' => 'N', 'BLACK' => 'n'],
            PieceType::PAWN->name => ['WHITE' => 'P', 'BLACK' => 'p'],
        ];

        return $symbols[$this->type->name][$this->color->name];
    }

    /**
     * Méthode Template: valide un mouvement dans l'ordre. 
     */
    public function canMove(Board $board, Position $target): bool
    {
        // 1. La pièce ne doit pas rester sur place
        if ($this->position->equals($target)) {
            return false;
        }

        // 2. La forme de mouvement doit être valide
        if (!$this->isValidMovementShape($target)) {
            return false;
        }

        // 3. La cible ne doit pas être occupée par un allié
        if (!$this->canCapture($board, $target)) {
            return false;
        }

        // 4. Si ce n'est pas un cavalier, le chemin doit être dégagé
        if ($this->type !== PieceType::KNIGHT) {
            if (!$board->isPathClear($this->position, $target)) {
                return false;
            }
        }

        return true;
    }

    abstract protected function isValidMovementShape(Position $target): bool;

    protected function canCapture(Board $board, Position $target): bool
    {
        $pieceAtTarget = $board->getPieceAt($target);
        if ($pieceAtTarget === null) {
            return true;
        }
        // On peut capturer si la pièce à la cible est un ennemi
        return $pieceAtTarget->getColor() !== $this->color;
    }
}
