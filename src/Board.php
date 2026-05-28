<?php

namespace Chess\Src;

use Chess\Src\Contract\Renderable;
use Chess\Src\Enum\PieceColor;
use Chess\Src\Piece\Piece;

class Board implements Renderable
{
    private array $pieces = [];

    /**
     * Place une pièce sur le plateau à sa position courante.
     *
     * @param Piece $piece La pièce à placer sur le plateau
     * @return void
     */
    public function placePiece(Piece $piece): void
    {
        $key = $piece->getPosition()->toKey();
        $this->pieces[$key] = $piece;
    }

    /**
     * Récupère la pièce présente à une position donnée.
     *
     * @param Position $position La position à inspecter
     * @return Piece|null La pièce trouvée, ou null si la case est vide
     */
    public function getPieceAt(Position $position): ?Piece
    {
        return $this->pieces[$position->toKey()] ?? null;
    }

    /**
     * Vérifie si une pièce est présente à une position donnée.
     *
     * @param Position $position La position à vérifier
     * @return bool Vrai si une pièce occupe la case
     */
    public function hasPieceAt(Position $position): bool
    {
        return isset($this->pieces[$position->toKey()]);
    }

    /**
     * Supprime la pièce présente à une position donnée.
     *
     * @param Position $position La position dont la pièce doit être retirée
     * @return void
     */
    public function removePieceAt(Position $position): void
    {
        unset($this->pieces[$position->toKey()]);
    }

    /**
     * Déplace une pièce d'une position à une autre sur le plateau.
     *
     * @param Position $from Position source de la pièce
     * @param Position $to   Position destination de la pièce
     * @return void
     */
    public function movePiece(Position $from, Position $to): void
    {
        $piece = $this->getPieceAt($from);

        $this->removePieceAt($from);
        $piece->setPosition($to);
        $this->pieces[$to->toKey()] = $piece;
    }

    /**
     * Vérifie si le chemin entre deux positions est libre de toute pièce.
     *
     * @param Position $from Position de départ
     * @param Position $to   Position d'arrivée
     * @return bool Vrai si aucune pièce ne bloque le chemin entre les deux positions
     */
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

    /**
     * Retourne toutes les pièces actuellement présentes sur le plateau.
     *
     * @return Piece[] Liste indexée de toutes les pièces du plateau
     */
    public function getPieces(): array
    {
        return array_values($this->pieces);
    }

    /**
     * Retourne la position du roi d'une couleur donnée.
     *
     * @param PieceColor $color La couleur du roi à rechercher
     * @return Position|null La position du roi, ou null s'il est introuvable
     */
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
    /**
     * Génère une représentation textuelle colorée du plateau dans le terminal.
     *
     * @return string La grille du plateau avec les pièces et les coordonnées
     */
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

    /**
     * Calcule le pas directionnel entre deux coordonnées d'une même axe.
     *
     * @param int $from Coordonnée de départ
     * @param int $to   Coordonnée d'arrivée
     * @return int -1, 0 ou 1 selon la direction
     */
    private function step(int $from, int $to): int
    {
        if ($to > $from)
            return 1;
        if ($to < $from)
            return -1;
        return 0;
    }
}