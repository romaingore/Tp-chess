<?php

namespace Chess\Src\Piece;

use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Position;

class Pawn extends Piece
{
    /**
     * Initialise le pion avec sa couleur et sa position de départ.
     *
     * @param PieceColor $color    La couleur du pion
     * @param Position   $position La position initiale du pion
     */
    public function __construct(PieceColor $color, Position $position)
    {
        parent::__construct($color, $position);
        $this->type = PieceType::PAWN;
    }

    /**
     * Vérifie que le pion se déplace vers l'avant d'une case, deux cases depuis sa rangée
     * de départ, ou d'une case en diagonale pour une capture.
     *
     * @param Position $target La position cible
     * @return bool Vrai si le déplacement respecte les règles du pion
     */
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
