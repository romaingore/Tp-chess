<?php

namespace Chess\Src\Enum;

enum PieceColor
{
    case WHITE;
    case BLACK;

    /**
     * Retourne la couleur opposée à la couleur courante.
     *
     * @return PieceColor La couleur adverse (WHITE retourne BLACK, et inversement)
     */
    public function opposite(): PieceColor
    {
        return match($this) {
            self::WHITE => self::BLACK,
            self::BLACK => self::WHITE,
        };
    }
}
