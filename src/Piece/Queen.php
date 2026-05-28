<?php

namespace Chess\Src\Piece;

use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Position;

class Queen extends Piece
{
    /**
     * Initialise la reine avec sa couleur et sa position de départ.
     *
     * @param PieceColor $color    La couleur de la reine
     * @param Position   $position La position initiale de la reine
     */
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::QUEEN;
    }

    /**
     * Vérifie que la reine se déplace en ligne droite ou en diagonale.
     *
     * @param Position $target La position cible
     * @return bool Vrai si le déplacement est horizontal, vertical ou diagonal
     */
    protected function isValidMovementShape(Position $target): bool
    {
        $rowDiff = abs($target->getRow() - $this->position->getRow());
        $colDiff = abs($target->getColumn() - $this->position->getColumn());

        $isStraight = $rowDiff === 0 || $colDiff === 0;
        $isDiagonal = $rowDiff === $colDiff;

        return $isStraight || $isDiagonal;
    }
}
