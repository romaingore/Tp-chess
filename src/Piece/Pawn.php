<?php

namespace Chess\Src\Piece;

use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Position;

class Pawn extends Piece
{
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::PAWN;
    }

    protected function isValidMovementShape(Position $target): bool
    {
        $rowDiff = $target->getRow() - $this->position->getRow();
        $colDiff = abs($target->getColumn() - $this->position->getColumn());

        $direction = $this->color === PieceColor::WHITE ? -1 : 1;
        $startingRow = $this->color === PieceColor::WHITE ? 6 : 1;

        if ($rowDiff === $direction && $colDiff === 0) {
            return true;
        }

        if ($rowDiff === 2 * $direction && $colDiff === 0 && $this->position->getRow() === $startingRow) {
            return true;
        }

        if ($rowDiff === $direction && $colDiff === 1) {
            return true;
        }

        return false;
    }
}
