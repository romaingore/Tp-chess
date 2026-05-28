<?php

namespace Chess\Src\Piece;

use Chess\Src\Board;
use Chess\Src\Contract\Renderable;
use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Position;

abstract class Piece implements Renderable
{
    protected PieceColor $color;
    protected Position $position;
    protected PieceType $type;
    private bool $hasMoved;

    /**
     * Initialise une pièce avec sa couleur et sa position de départ.
     *
     * @param PieceColor $color    La couleur de la pièce
     * @param Position   $position La position initiale de la pièce sur le plateau
     */
    public function __construct(PieceColor $color, Position $position)
    {
        $this->color = $color;
        $this->position = $position;
        $this->hasMoved = false;
    }

    /**
     * Retourne la couleur de la pièce.
     *
     * @return PieceColor La couleur de la pièce
     */
    public function getColor(): PieceColor
    {
        return $this->color;
    }

    /**
     * Retourne la position actuelle de la pièce sur le plateau.
     *
     * @return Position La position courante
     */
    public function getPosition(): Position
    {
        return $this->position;
    }

    /**
     * Met à jour la position de la pièce et marque qu'elle a été déplacée.
     *
     * @param Position $position La nouvelle position de la pièce
     * @return void
     */
    public function setPosition(Position $position): void
    {
        $this->position = $position;
        $this->hasMoved = true;
    }

    /**
     * Retourne le type de la pièce.
     *
     * @return PieceType Le type de la pièce
     */
    public function getType(): PieceType
    {
        return $this->type;
    }

    /**
     * Indique si la pièce a déjà été déplacée au moins une fois.
     *
     * @return bool Vrai si la pièce a déjà bougé
     */
    public function getHasMoved(): bool
    {
        return $this->hasMoved;
    }

    /**
     * Génère la représentation textuelle de la pièce (majuscule pour blanc, minuscule pour noir).
     *
     * @return string Le caractère représentant la pièce
     */
    public function render(): string
    {
        $letter = match ($this->type) {
            PieceType::KING => 'K',
            PieceType::QUEEN => 'Q',
            PieceType::ROOK => 'R',
            PieceType::BISHOP => 'B',
            PieceType::KNIGHT => 'N',
            PieceType::PAWN => 'P',
        };

        return $this->color === PieceColor::WHITE ? $letter : strtolower($letter);
    }

    /**
     * Vérifie si la pièce peut se déplacer vers une position cible selon les règles générales.
     *
     * @param Board    $board  Le plateau de jeu courant
     * @param Position $target La position cible
     * @return bool Vrai si le déplacement est légalement possible
     */
    public function canMove(Board $board, Position $target): bool
    {
        if ($this->position->equals($target)) {
            return false;
        }

        if (!$this->isValidMovementShape($target)) {
            return false;
        }

        if (!$this->canCapture($board, $target)) {
            return false;
        }

        if ($this->type !== PieceType::KNIGHT && !$board->isPathClear($this->position, $target)) {
            return false;
        }

        return true;
    }

    /**
     * Vérifie si la pièce peut capturer ce qui se trouve à la position cible.
     *
     * @param Board    $board  Le plateau de jeu courant
     * @param Position $target La position cible à évaluer
     * @return bool Vrai si la case est vide ou occupée par une pièce adverse
     */
    protected function canCapture(Board $board, Position $target): bool
    {
        $piece = $board->getPieceAt($target);

        if ($piece === null) {
            return true;
        }

        return $piece->getColor() !== $this->color;
    }

    /**
     * Vérifie si la forme du déplacement correspond aux règles propres à ce type de pièce.
     *
     * @param Position $target La position cible
     * @return bool Vrai si la trajectoire est valide pour ce type de pièce
     */
    abstract protected function isValidMovementShape(Position $target): bool;
}