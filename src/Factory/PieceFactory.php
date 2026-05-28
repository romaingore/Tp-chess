<?php

namespace Chess\Src\Factory;

use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Piece\Bishop;
use Chess\Src\Piece\King;
use Chess\Src\Piece\Knight;
use Chess\Src\Piece\Pawn;
use Chess\Src\Piece\Piece;
use Chess\Src\Piece\Queen;
use Chess\Src\Piece\Rook;
use Chess\Src\Position;

class PieceFactory
{
    /**
     * Crée et retourne une instance de pièce correspondant au type, à la couleur et à la position donnés.
     *
     * @param PieceType  $type     Le type de pièce à instancier
     * @param PieceColor $color    La couleur de la pièce à créer
     * @param Position   $position La position initiale de la pièce
     * @return Piece La pièce nouvellement créée
     */
    public function create(PieceType $type, PieceColor $color, Position $position): Piece
    {
        return match ($type) {
            PieceType::KING   => new King($color, $position),
            PieceType::QUEEN  => new Queen($color, $position),
            PieceType::ROOK   => new Rook($color, $position),
            PieceType::BISHOP => new Bishop($color, $position),
            PieceType::KNIGHT => new Knight($color, $position),
            PieceType::PAWN   => new Pawn($color, $position),
        };
    }
}
