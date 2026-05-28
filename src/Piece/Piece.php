<?php

namespace Chess\Src\Piece;

use Chess\Src\Board;
use Chess\Src\Contract\Renderable;
use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Position;

abstract class Piece implements Renderable
{
    protected PieceColor $color;
    protected Position $position;
    protected PieceType $type;
    private bool $hasMoved;

    public function __construct(PieceColor $color, Position $position)
    {
        $this->color = $color;
        $this->position = $position;
        $this->hasMoved = false;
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

    public function getType(): PieceType
    {
        return $this->type;
    }

    public function getHasMoved(): bool
    {
        return $this->hasMoved;
    }

    public function render(): string
    {
        $letter = match ($this->type) {
            PieceType::KING => 'K',
            PieceType::QUEEN => 'Q',
            PieceType::ROOK => 'R',
            PieceType::BISHOP => 'B',
            PieceType::KNIGHT => 'N',
            PieceType::PAWN => 'P',
        };

        return $this->color === PieceColor::WHITE ? $letter : strtolower($letter);
    }

    public function canMove(Board $board, Position $target): bool
    {
        if ($this->position->equals($target)) {
            return false;
        }

        if (!$this->isValidMovementShape($target)) {
            return false;
        }

        if (!$this->canCapture($board, $target)) {
            return false;
        }

        if ($this->type !== PieceType::KNIGHT && !$board->isPathClear($this->position, $target)) {
            return false;
        }

        return true;
    }

    protected function canCapture(Board $board, Position $target): bool
    {
        $piece = $board->getPieceAt($target);

        if ($piece === null) {
            return true;
        }

        return $piece->getColor() !== $this->color;
    }

    abstract protected function isValidMovementShape(Position $target): bool;
}