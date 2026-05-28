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

    public function __construct()
    {
        $this->board = new Board();
        $this->currentPlayer = PieceColor::WHITE;
        $this->pieceFactory = new PieceFactory();
    }

    public function start(): void
    {
        $this->setupPieces();
    }

    public function getBoard(): Board
    {
        return $this->board;
    }

    public function getCurrentPlayer(): PieceColor
    {
        return $this->currentPlayer;
    }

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

    private function executeEnPassant(Piece $piece, Move $move): void
    {
        $capturedPawnRow = $piece->getColor() === PieceColor::WHITE
            ? $move->getTo()->getRow() + 1
            : $move->getTo()->getRow() - 1;

        $this->board->removePieceAt(new Position($capturedPawnRow, $move->getTo()->getColumn()));
        $this->board->movePiece($move->getFrom(), $move->getTo());
    }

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

    private function isPromotable(Piece $piece): bool
    {
        return $piece->getType() === PieceType::PAWN
            && ($piece->getPosition()->getRow() === 0 || $piece->getPosition()->getRow() === 7);
    }

    private function promote(Piece $piece): void
    {
        $piecePosition = $piece->getPosition();

        $this->board->removePieceAt($piecePosition);
        $queen = $this->pieceFactory->create(PieceType::QUEEN, $piece->getColor(), $piecePosition);
        $this->board->placePiece($queen);
    }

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

    private function switchPlayer(): void
    {
        $this->currentPlayer = $this->currentPlayer->opposite();
    }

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
