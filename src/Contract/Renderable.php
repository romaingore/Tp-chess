<?php

namespace Chess\Src\Contract;

interface Renderable
{
    /**
     * Génère et retourne la représentation textuelle de l'objet.
     *
     * @return string La représentation sous forme de chaîne
     */
    public function render(): string;
}
