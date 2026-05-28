<?php

require_once __DIR__ . '/Position.php';
require_once __DIR__ . '/Move.php';
require_once __DIR__ . '/Board.php';
require_once __DIR__ . '/Enum/PieceColor.php';
require_once __DIR__ . '/Enum/PieceType.php';
require_once __DIR__ . '/Factory/PieceFactory.php';
require_once __DIR__ . '/Exception/ChessException.php';
require_once __DIR__ . '/Exception/NoPieceException.php';
require_once __DIR__ . '/Exception/WrongTurnException.php';
require_once __DIR__ . '/Exception/InvalidMoveException.php';
require_once __DIR__ . '/Exception/OccupiedByAllyException.php';

use Enum\PieceColor;
use Enum\PieceType;

class Game
{
    private Board $board;
    private PieceColor $currentPlayer;
    private PieceFactory $pieceFactory;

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

    /**
     * Exécute un mouvement, en appliquant toutes les règles métier dans l'ordre prescrit.
     *
     * @throws NoPieceException
     * @throws WrongTurnException
     * @throws InvalidMoveException
     * @throws OccupiedByAllyException
     */
    public function play(Move $move): void
    {
        $from = $move->getFrom();
        $to = $move->getTo();

        // 1. On récupère la pièce à la position de départ
        $piece = $this->board->getPieceAt($from);

        // 2. Pas de pièce à la position de départ
        if ($piece === null) {
            throw new NoPieceException(
                "No piece at position {$from->toKey()}."
            );
        }

        // 3 & 4. Vérifier si c'est le tour du bon joueur
        if ($piece->getColor() !== $this->currentPlayer) {
            throw new WrongTurnException(
                "It is {$this->currentPlayer->name}'s turn, but the piece at {$from->toKey()} is {$piece->getColor()->name}."
            );
        }

        // 5. Vérifier si la cible n'est pas occupée par un allié (avant canMove complet, pour une exception claire)
        $target = $this->board->getPieceAt($to);
        if ($target !== null && $target->getColor() === $this->currentPlayer) {
            throw new OccupiedByAllyException(
                "Square {$to->toKey()} is occupied by an allied piece."
            );
        }

        // 6 & 7. Valider le mouvement via la logique de la pièce (forme + chemin)
        if (!$piece->canMove($this->board, $to)) {
            throw new InvalidMoveException(
                "The piece at {$from->toKey()} cannot move to {$to->toKey()}."
            );
        }

        // Détection du roque : le Roi se déplace de 2 cases horizontalement
        $isCastling = false;
        if ($piece->getType() === PieceType::KING && abs($to->getColumn() - $from->getColumn()) === 2) {
            $isCastling = true;

            // Le Roi ne doit pas être en échec au départ du roque
            if ($this->isCheck($this->currentPlayer)) {
                throw new InvalidMoveException("Cannot castle while in check.");
            }

            // Déterminer la direction (1 pour petit roque, -1 pour grand roque)
            $step = ($to->getColumn() > $from->getColumn()) ? 1 : -1;
            $startRow = $from->getRow();

            // Vérifier que la case de passage n'est pas attaquée
            $passingPos = new Position($startRow, $from->getColumn() + $step);
            if ($this->isSquareAttacked($passingPos, $this->currentPlayer)) {
                throw new InvalidMoveException("Cannot castle through an attacked square ({$passingPos->toKey()}).");
            }

            // Vérifier que la case d'arrivée n'est pas attaquée
            if ($this->isSquareAttacked($to, $this->currentPlayer)) {
                throw new InvalidMoveException("Cannot castle into check ({$to->toKey()}).");
            }
        }

        // 8. Exécuter le mouvement sur l'échiquier
        $this->board->movePiece($from, $to);

        // Si le roque est validé et exécuté, déplacer également la Tour correspondante
        if ($isCastling) {
            $startRow = $from->getRow();
            if ($to->getColumn() === 6) {
                // Petit roque : Tour du coin (colonne 7) se place en colonne 5
                $rookFrom = new Position($startRow, 7);
                $rookTo = new Position($startRow, 5);
                $this->board->movePiece($rookFrom, $rookTo);
            } else {
                // Grand roque : Tour du coin (colonne 0) se place en colonne 3
                $rookFrom = new Position($startRow, 0);
                $rookTo = new Position($startRow, 3);
                $this->board->movePiece($rookFrom, $rookTo);
            }
        }

        // Détection et exécution de la Promotion d'un pion
        $movedPiece = $this->board->getPieceAt($to);
        if ($movedPiece !== null && $movedPiece->getType() === PieceType::PAWN) {
            $promotionRow = $movedPiece->getColor() === PieceColor::WHITE ? 0 : 7;
            if ($to->getRow() === $promotionRow) {
                // Par défaut, promotion en Reine si non spécifié
                $promoType = $move->getPromotionType() ?? PieceType::QUEEN;
                
                // On retire le pion promu du plateau
                $this->board->removePieceAt($to);
                
                // On crée la nouvelle pièce majeure via la factory
                $promotedPiece = $this->pieceFactory->create($promoType, $movedPiece->getColor(), $to);
                $promotedPiece->setHasMoved(true); // Marquée comme ayant bougé
                
                // On la place sur le plateau
                $this->board->placePiece($promotedPiece);
            }
        }

        // 9. Changer le joueur actuel
        $this->switchPlayer();
    }

    /**
     * Vérifie si le roi de la couleur donnée est actuellement en échec.
     */
    public function isCheck(PieceColor $color): bool
    {
        // 1. Trouver la position du roi
        $kingPosition = $this->board->getKingPosition($color);
        if ($kingPosition === null) {
            return false;
        }

        // 2 & 3. Vérifier si une pièce ennemie peut atteindre la position du roi
        foreach ($this->board->getPieces() as $piece) {
            if ($piece->getColor() === $color) {
                continue; // sauter les alliés
            }
            if ($piece->canMove($this->board, $kingPosition)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie si une case spécifique est attaquée par l'adversaire.
     */
    public function isSquareAttacked(Position $position, PieceColor $kingColor): bool
    {
        $enemyColor = $kingColor->opposite();

        // Si la case est vide, on place temporairement un pion fictif de la couleur du Roi.
        // Cela permet aux pions adverses (qui ne capturent qu'en diagonale) et aux autres pièces
        // de valider correctement une intention d'attaque vers cette case.
        $hasPiece = $this->board->hasPieceAt($position);
        $originalPiece = $hasPiece ? $this->board->getPieceAt($position) : null;

        if (!$hasPiece) {
            $dummy = $this->pieceFactory->create(PieceType::PAWN, $kingColor, $position);
            $this->board->placePiece($dummy);
        }

        $isAttacked = false;
        foreach ($this->board->getPieces() as $piece) {
            if ($piece->getColor() !== $enemyColor) {
                continue;
            }
            if ($piece->canMove($this->board, $position)) {
                $isAttacked = true;
                break;
            }
        }

        // Rétablir l'état du plateau
        if (!$hasPiece) {
            $this->board->removePieceAt($position);
        } else {
            $this->board->placePiece($originalPiece);
        }

        return $isAttacked;
    }

    private function setupPieces(): void
    {
        $backRank = [
            PieceType::ROOK,
            PieceType::KNIGHT,
            PieceType::BISHOP,
            PieceType::QUEEN,
            PieceType::KING,
            PieceType::BISHOP,
            PieceType::KNIGHT,
            PieceType::ROOK,
        ];

        // Rang arrière noir sur la ligne 0
        foreach ($backRank as $col => $type) {
            $this->board->placePiece(
                $this->pieceFactory->create($type, PieceColor::BLACK, new Position(0, $col))
            );
        }

        // Pions noirs sur la ligne 1
        for ($col = 0; $col <= 7; $col++) {
            $this->board->placePiece(
                $this->pieceFactory->create(PieceType::PAWN, PieceColor::BLACK, new Position(1, $col))
            );
        }

        // Pions blancs sur la ligne 6
        for ($col = 0; $col <= 7; $col++) {
            $this->board->placePiece(
                $this->pieceFactory->create(PieceType::PAWN, PieceColor::WHITE, new Position(6, $col))
            );
        }

        // Rang arrière blanc sur la ligne 7
        foreach ($backRank as $col => $type) {
            $this->board->placePiece(
                $this->pieceFactory->create($type, PieceColor::WHITE, new Position(7, $col))
            );
        }
    }

    private function switchPlayer(): void
    {
        $this->currentPlayer = $this->currentPlayer->opposite();
    }
}
