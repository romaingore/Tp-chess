<?php

namespace Chess\Src;

use Chess\Src\Enum\PieceColor;
use Chess\Src\Enum\PieceType;
use Chess\Src\Exception\InvalidMoveException;
use Chess\Src\Exception\NoPieceException;
use Chess\Src\Exception\OccupiedByAllyException;
use Chess\Src\Exception\WrongTurnException;
use Chess\Src\Factory\PieceFactory;
use Chess\Src\Piece\Piece;

class Game
{
    private Board $board;
    private PieceColor $currentPlayer;
    private PieceFactory $pieceFactory;
    private ?Position $enPassantTarget = null;

    /**
     * Initialise une nouvelle partie avec un plateau vide et les blancs comme joueur courant.
     */
    public function __construct()
    {
        $this->board = new Board();
        $this->currentPlayer = PieceColor::WHITE;
        $this->pieceFactory = new PieceFactory();
    }

    /**
     * Démarre la partie en plaçant toutes les pièces à leur position initiale.
     *
     * @return void
     */
    public function start(): void
    {
        $this->setupPieces();
    }

    /**
     * Retourne le plateau de jeu courant.
     *
     * @return Board Le plateau de jeu
     */
    public function getBoard(): Board
    {
        return $this->board;
    }

    /**
     * Retourne la couleur du joueur dont c'est le tour.
     *
     * @return PieceColor La couleur du joueur courant
     */
    public function getCurrentPlayer(): PieceColor
    {
        return $this->currentPlayer;
    }

    /**
     * Exécute un mouvement pour le joueur courant après validation des règles.
     *
     * @param Move $move Le mouvement à jouer
     * @return void
     * @throws NoPieceException         Si aucune pièce ne se trouve à la position de départ
     * @throws WrongTurnException       Si la pièce n'appartient pas au joueur courant
     * @throws OccupiedByAllyException  Si la case cible est occupée par une pièce alliée
     * @throws InvalidMoveException     Si le mouvement est invalide selon les règles de la pièce
     */
    public function play(Move $move): void
    {
        $piece = $this->board->getPieceAt($move->getFrom());
        $targetPiece = $this->board->getPieceAt($move->getTo());

        if ($piece === null) {
            throw new NoPieceException("Aucune pièce en " . $move->getFrom()->toKey());
        }

        if ($piece->getColor() !== $this->currentPlayer) {
            throw new WrongTurnException("C'est au tour des " . ($this->currentPlayer === PieceColor::WHITE ? "blancs" : "noirs"));
        }

        if ($piece->getType() === PieceType::KING && abs($move->getFrom()->getColumn() - $move->getTo()->getColumn()) === 2) {
            $this->castling($move);
            $this->enPassantTarget = null;
            $this->switchPlayer();
            return;
        }

        if ($this->isEnPassant($piece, $move)) {
            $this->executeEnPassant($piece, $move);
            $this->enPassantTarget = null;
            $this->switchPlayer();
            return;
        }

        if ($targetPiece !== null && $targetPiece->getColor() === $this->currentPlayer) {
            throw new OccupiedByAllyException("La case cible est occupée par une pièce alliée");
        }

        if (!$piece->canMove($this->board, $move->getTo())) {
            throw new InvalidMoveException("Déplacement invalide pour " . $piece->getType()->name);
        }

        $this->enPassantTarget = $this->resolveEnPassantTarget($piece, $move);

        $this->board->movePiece($move->getFrom(), $move->getTo());

        if ($this->isPromotable($piece)) {
            $this->promote($piece);
        }

        $this->switchPlayer();
    }

    /**
     * Vérifie si le roi d'une couleur donnée est en échec.
     *
     * @param PieceColor $color La couleur du roi à vérifier
     * @return bool Vrai si le roi de cette couleur est en échec
     */
    public function isCheck(PieceColor $color): bool
    {
        $kingPosition = $this->board->getKingPosition($color);

        if ($kingPosition === null) {
            return false;
        }

        $opponentColor = $color->opposite();

        foreach ($this->board->getPieces() as $piece) {
            if ($piece->getColor() !== $opponentColor) {
                continue;
            }

            if ($piece->canMove($this->board, $kingPosition)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Détermine si le mouvement correspond à une prise en passant valide.
     *
     * @param Piece $piece Le pion qui tente le mouvement
     * @param Move  $move  Le mouvement à évaluer
     * @return bool Vrai si le mouvement est une prise en passant légale
     */
    private function isEnPassant(Piece $piece, Move $move): bool
    {
        if ($piece->getType() !== PieceType::PAWN) {
            return false;
        }

        if ($this->enPassantTarget === null) {
            return false;
        }

        $colDiff = abs($move->getFrom()->getColumn() - $move->getTo()->getColumn());
        $direction = $piece->getColor() === PieceColor::WHITE ? -1 : 1;
        $rowDiff = $move->getTo()->getRow() - $move->getFrom()->getRow();

        return $colDiff === 1
            && $rowDiff === $direction
            && $move->getTo()->equals($this->enPassantTarget);
    }

    /**
     * Exécute la capture en passant en supprimant le pion capturé et en déplaçant le pion attaquant.
     *
     * @param Piece $piece Le pion qui effectue la prise en passant
     * @param Move  $move  Le mouvement de prise en passant
     * @return void
     */
    private function executeEnPassant(Piece $piece, Move $move): void
    {
        $capturedPawnRow = $piece->getColor() === PieceColor::WHITE
            ? $move->getTo()->getRow() + 1
            : $move->getTo()->getRow() - 1;

        $this->board->removePieceAt(new Position($capturedPawnRow, $move->getTo()->getColumn()));
        $this->board->movePiece($move->getFrom(), $move->getTo());
    }

    /**
     * Calcule la case cible de prise en passant après un double pas d'un pion.
     *
     * @param Piece $piece Le pion qui vient de se déplacer
     * @param Move  $move  Le mouvement effectué
     * @return Position|null La case en passant disponible, ou null si non applicable
     */
    private function resolveEnPassantTarget(Piece $piece, Move $move): ?Position
    {
        if ($piece->getType() !== PieceType::PAWN) {
            return null;
        }

        $rowDiff = abs($move->getTo()->getRow() - $move->getFrom()->getRow());

        if ($rowDiff !== 2) {
            return null;
        }

        $targetRow = $piece->getColor() === PieceColor::WHITE
            ? $move->getTo()->getRow() + 1
            : $move->getTo()->getRow() - 1;

        return new Position($targetRow, $move->getTo()->getColumn());
    }

    /**
     * Vérifie si un pion peut être promu (a atteint la rangée opposée).
     *
     * @param Piece $piece La pièce à vérifier
     * @return bool Vrai si la pièce est un pion en position de promotion
     */
    private function isPromotable(Piece $piece): bool
    {
        return $piece->getType() === PieceType::PAWN
            && ($piece->getPosition()->getRow() === 0 || $piece->getPosition()->getRow() === 7);
    }

    /**
     * Promeut un pion en reine à sa position courante.
     *
     * @param Piece $piece Le pion à promouvoir
     * @return void
     */
    private function promote(Piece $piece): void
    {
        $piecePosition = $piece->getPosition();

        $this->board->removePieceAt($piecePosition);
        $queen = $this->pieceFactory->create(PieceType::QUEEN, $piece->getColor(), $piecePosition);
        $this->board->placePiece($queen);
    }

    /**
     * Place toutes les pièces des deux couleurs à leur position initiale standard.
     *
     * @return void
     */
    private function setupPieces(): void
    {
        $backRow = [
            PieceType::ROOK,
            PieceType::KNIGHT,
            PieceType::BISHOP,
            PieceType::QUEEN,
            PieceType::KING,
            PieceType::BISHOP,
            PieceType::KNIGHT,
            PieceType::ROOK,
        ];

        foreach ($backRow as $col => $type) {
            $this->board->placePiece(
                $this->pieceFactory->create($type, PieceColor::BLACK, new Position(0, $col))
            );
            $this->board->placePiece(
                $this->pieceFactory->create($type, PieceColor::WHITE, new Position(7, $col))
            );
        }

        for ($col = 0; $col < 8; $col++) {
            $this->board->placePiece(
                $this->pieceFactory->create(PieceType::PAWN, PieceColor::BLACK, new Position(1, $col))
            );
            $this->board->placePiece(
                $this->pieceFactory->create(PieceType::PAWN, PieceColor::WHITE, new Position(6, $col))
            );
        }
    }

    /**
     * Passe le tour au joueur adverse.
     *
     * @return void
     */
    private function switchPlayer(): void
    {
        $this->currentPlayer = $this->currentPlayer->opposite();
    }

    /**
     * Exécute le roque si les conditions sont réunies (roi et tour non bougés, chemin libre).
     *
     * @param Move $move Le mouvement de roque demandé
     * @return void
     * @throws InvalidMoveException Si le roque est impossible
     */
    private function castling(Move $move): void
    {
        $row = $this->currentPlayer === PieceColor::WHITE ? 7 : 0;
        $rookColumn = $move->getTo()->getColumn() === 6 ? 7 : 0;
        $rook = $this->board->getPieceAt(new Position($row, $rookColumn));
        $king = $this->board->getPieceAt($move->getFrom());
        $pathClear = $this->board->isPathClear($king->getPosition(), $rook->getPosition());

        if ($rook === null || $king->getHasMoved() || $rook->getHasMoved() || !$pathClear) {
            throw new InvalidMoveException();
        }

        if ($move->getTo()->getColumn() === 6) {
            $this->board->movePiece($king->getPosition(), new Position($row, 6));
            $this->board->movePiece($rook->getPosition(), new Position($row, 5));
        } else {
            $this->board->movePiece($king->getPosition(), new Position($row, 2));
            $this->board->movePiece($rook->getPosition(), new Position($row, 3));
        }
    }
}
