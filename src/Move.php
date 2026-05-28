<?php

require_once __DIR__ . '/Position.php';

class Move
{
    private Position $from;
    private Position $to;
    private ?\Enum\PieceType $promotionType;

    public function __construct(Position $from, Position $to, ?\Enum\PieceType $promotionType = null)
    {
        $this->from = $from;
        $this->to   = $to;
        $this->promotionType = $promotionType;
    }

    public function getFrom(): Position
    {
        return $this->from;
    }

    public function getTo(): Position
    {
        return $this->to;
    }

    public function getPromotionType(): ?\Enum\PieceType
    {
        return $this->promotionType;
    }
}
