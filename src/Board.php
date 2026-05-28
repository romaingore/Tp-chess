<?php

namespace Chess\Src;

use Chess\Src\Contract\Renderable;
use Chess\Src\Enum\PieceColor;
use Chess\Src\Piece\Piece;

class Board implements Renderable
{
    private array $pieces = [];

    public function placePiece(Piece $piece): void
    {
        $key = $piece->getPosition()->toKey();
        $this->pieces[$key] = $piece;
    }

    public function getPieceAt(Position $position): ?Piece
    {
        return $this->pieces[$position->toKey()] ?? null;
    }

    public function hasPieceAt(Position $position): bool
    {
        return isset($this->pieces[$position->toKey()]);
    }

    public function removePieceAt(Position $position): void
    {
        unset($this->pieces[$position->toKey()]);
    }

    public function movePiece(Position $from, Position $to): void
    {
        $piece = $this->getPieceAt($from);

        $this->removePieceAt($from);
        $piece->setPosition($to);
        $this->pieces[$to->toKey()] = $piece;
    }

    public function isPathClear(Position $from, Position $to): bool
    {
        $rowStep = $this->step($from->getRow(), $to->getRow());
        $colStep = $this->step($from->getColumn(), $to->getColumn());

        $row = $from->getRow() + $rowStep;
        $col = $from->getColumn() + $colStep;

        while ($row !== $to->getRow() || $col !== $to->getColumn()) {
            if ($this->hasPieceAt(new Position($row, $col))) {
                return false;
            }

            $row += $rowStep;
            $col += $colStep;
        }

        return true;
    }

    public function getPieces(): array
    {
        return array_values($this->pieces);
    }

    public function getKingPosition(PieceColor $color): ?Position
    {
        foreach ($this->pieces as $piece) {
            if ($piece->getColor() === $color && $piece->getType()->name === 'KING') {
                return $piece->getPosition();
            }
        }

        return null;
    }
    // fait avec l'ia de TOM BURY 
    public function render(): string
    {
        $out = "\n    0  1  2  3  4  5  6  7\n";
        $out .= "  +------------------------+\n";

        for ($r = 0; $r <= 7; $r++) {
            $out .= $r . " |";
            for ($c = 0; $c <= 7; $c++) {
                $pos = new Position($r, $c);
                $p = $this->getPieceAt($pos);

                $isDark = ($r + $c) % 2 !== 0;
                $bg = $isDark ? "\e[48;5;240m" : "\e[48;5;245m";
                $reset = "\e[0m";

                $char = $p ? $p->render() : " ";
                $out .= $bg . " " . $char . " " . $reset;
            }
            $out .= "| " . $r . "\n";
        }

        $out .= "  +------------------------+\n";
        $out .= "    0  1  2  3  4  5  6  7\n";

        return $out;
    }

    private function step(int $from, int $to): int
    {
        if ($to > $from)
            return 1;
        if ($to < $from)
            return -1;
        return 0;
    }
}