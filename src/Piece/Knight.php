<?php

namespace Chess\Src\Piece;

use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Position;

class Knight extends Piece
{
    /**
     * Initialise le cavalier avec sa couleur et sa position de départ.
     *
     * @param PieceColor $color    La couleur du cavalier
     * @param Position   $position La position initiale du cavalier
     */
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::KNIGHT;
    }

    /**
     * Vérifie que le cavalier se déplace en L (2 cases dans un sens, 1 dans l'autre).
     *
     * @param Position $target La position cible
     * @return bool Vrai si le déplacement forme un L valide
     */
    protected function isValidMovementShape(Position $target): bool
    {
        $rowDiff = abs($target->getRow() - $this->position->getRow());
        $colDiff = abs($target->getColumn() - $this->position->getColumn());

        return ($rowDiff === 2 && $colDiff === 1)
            || ($rowDiff === 1 && $colDiff === 2);
    }
}
