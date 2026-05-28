<?php

namespace Chess\Src\Piece;

use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Position;

class King extends Piece
{
    /**
     * Initialise le roi avec sa couleur et sa position de départ.
     *
     * @param PieceColor $color    La couleur du roi
     * @param Position   $position La position initiale du roi
     */
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::KING;
    }

    /**
     * Vérifie que le roi se déplace d'au plus une case dans n'importe quelle direction.
     *
     * @param Position $target La position cible
     * @return bool Vrai si le déplacement est d'au plus une case
     */
    protected function isValidMovementShape(Position $target): bool
    {
        $rowDiff = abs($target->getRow() - $this->position->getRow());
        $colDiff = abs($target->getColumn() - $this->position->getColumn());

        return $rowDiff <= 1 && $colDiff <= 1;
    }
}
