<?php

namespace Chess\Src;

use InvalidArgumentException;

class Position
{
    private int $row;
    private int $column;

    /**
     * Initialise une position sur l'échiquier avec une ligne et une colonne valides.
     *
     * @param int $row    Indice de la ligne (0 à 7)
     * @param int $column Indice de la colonne (0 à 7)
     * @throws InvalidArgumentException Si la ligne ou la colonne est hors des limites du plateau
     */
    public function __construct(int $row, int $column)
    {
        if ($row < 0 || $row > 7) {
            throw new InvalidArgumentException("La ligne doit être comprise entre 0 et 7, reçu : $row");
        }
        if ($column < 0 || $column > 7) {
            throw new InvalidArgumentException("La colonne doit être comprise entre 0 et 7, reçu : $column");
        }

        $this->row = $row;
        $this->column = $column;
    }

    /**
     * Retourne l'indice de la ligne de la position.
     *
     * @return int Indice de la ligne (0 à 7)
     */
    public function getRow(): int
    {
        return $this->row;
    }

    /**
     * Retourne l'indice de la colonne de la position.
     *
     * @return int Indice de la colonne (0 à 7)
     */
    public function getColumn(): int
    {
        return $this->column;
    }

    /**
     * Vérifie si deux positions sont identiques.
     *
     * @param Position $other La position à comparer
     * @return bool Vrai si les deux positions ont les mêmes coordonnées
     */
    public function equals(Position $other): bool
    {
        return $this->row === $other->row && $this->column === $other->column;
    }

    /**
     * Convertit la position en clé de chaîne pour une utilisation comme index de tableau.
     *
     * @return string La clé sous la forme "ligne:colonne"
     */
    public function toKey(): string
    {
        return "{$this->row}:{$this->column}";
    }

    /**
     * Crée une instance de Position à partir d'une clé de chaîne.
     *
     * @param string $key La clé sous la forme "ligne:colonne"
     * @return Position La position correspondante
     */
    public static function fromKey(string $key): Position
    {
        [$row, $column] = explode(':', $key);
        return new Position((int) $row, (int) $column);
    }
}
