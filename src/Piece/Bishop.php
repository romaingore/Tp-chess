<?php

namespace Chess\Src\Piece;

use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Position;

class Bishop extends Piece
{
    /**
     * Initialise le fou avec sa couleur et sa position de départ.
     *
     * @param PieceColor $color    La couleur du fou
     * @param Position   $position La position initiale du fou
     */
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::BISHOP;
    }

    /**
     * Vérifie que le fou se déplace uniquement en diagonale.
     *
     * @param Position $target La position cible
     * @return bool Vrai si le déplacement est strictement diagonal
     */
    protected function isValidMovementShape(Position $target): bool
    {
        $rowDiff = abs($target->getRow() - $this->position->getRow());
        $colDiff = abs($target->getColumn() - $this->position->getColumn());

        return $rowDiff === $colDiff;
    }
}
