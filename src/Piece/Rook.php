<?php

namespace Chess\Src\Piece;

use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Position;

class Rook extends Piece
{
    /**
     * Initialise la tour avec sa couleur et sa position de départ.
     *
     * @param PieceColor $color    La couleur de la tour
     * @param Position   $position La position initiale de la tour
     */
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::ROOK;
    }

    /**
     * Vérifie que la tour se déplace uniquement en ligne droite (horizontale ou verticale).
     *
     * @param Position $target La position cible
     * @return bool Vrai si le déplacement est horizontal ou vertical
     */
    protected function isValidMovementShape(Position $target): bool
    {
        return $target->getRow() === $this->position->getRow()
            || $target->getColumn() === $this->position->getColumn();
    }
}
