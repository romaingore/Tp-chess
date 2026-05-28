<?php

namespace Chess\Src;

class Move
{
    private Position $from;
    private Position $to;

    /**
     * Initialise un mouvement avec une position de départ et une position d'arrivée.
     *
     * @param Position $from Position de départ de la pièce
     * @param Position $to   Position d'arrivée de la pièce
     */
    public function __construct(Position $from, Position $to)
    {
        $this->from = $from;
        $this->to   = $to;
    }

    /**
     * Retourne la position de départ du mouvement.
     *
     * @return Position La position source
     */
    public function getFrom(): Position
    {
        return $this->from;
    }

    /**
     * Retourne la position d'arrivée du mouvement.
     *
     * @return Position La position cible
     */
    public function getTo(): Position
    {
        return $this->to;
    }
}
