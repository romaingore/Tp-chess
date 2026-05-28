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
