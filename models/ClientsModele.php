<?php

namespace models;

use models\base\SQL;
use models\classes\Client;
use PDO;
use routes\Cli;

class ClientsModele extends SQL
{
    public function __construct()
    {
        parent::__construct('client', 'id');
    }

    /**
     * Liste les clients présents en base de données
     * @param int $limit
     * @param int $page
     * @return Client[]
     */

    public function liste(int $limit = 10, int $page = 0): array
    {
        $offset = $page * $limit;

        $query = "SELECT * FROM client ORDER BY id ASC LIMIT :limit OFFSET :offset";
        $stmt = SQL::getPdo()->prepare($query);

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        // On récupère les résultats bruts
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // On transforme chaque ligne SQL en objet Client
        $clients = [];
        foreach ($rows as $row) {
            $clients[] = Client::fromDbRow($row);
        }

        return $clients;
    }


    /**
     * Retourne une liste de client correspondant au critère de recherche
     * @param string $keyword
     * @param int $limit
     * @param int $page
     * @return Client[]
     */

    public function recherche(string $keyword = "", int $limit = 10, int $page = 0): array
    {
        $pdo = SQL::getPdo();
        $offset = $page * $limit;

        // On utilise des paramètres positionnels pour éviter les problèmes de LIMIT/OFFSET
        $sql = "
            SELECT * FROM client
            WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ?
            ORDER BY id ASC
            LIMIT ? OFFSET ?
        ";

        $stmt = $pdo->prepare($sql);
        $kw = "%{$keyword}%";
        $stmt->execute([$kw, $kw, $kw, $limit, $offset]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $clients = [];
        foreach ($rows as $row) {
            $clients[] = \models\classes\Client::fromDbRow($row);
        }

        return $clients;
    }


    // Récupère un client par son ID
    public function findById(int $id): ?array
    {
        $query = "SELECT * FROM client WHERE id = :id";
        $stmt = SQL::getPdo()->prepare($query);
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result !== false ? $result : null;
    }

    /**
     * Compte le nombre total de clients (utile pour la pagination).
     */

    public function countAll(?string $keyword = null): int
    {
        $pdo = \models\base\SQL::getPdo();

        $kw = trim((string)$keyword);
        if ($kw !== '') {
            // Paramètres positionnels => zéro ambiguïté
            $sql = "SELECT COUNT(*) FROM client
                    WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ?";
            $like = "%{$kw}%";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$like, $like, $like]);
            return (int)$stmt->fetchColumn();
        }

        // Pas de filtre => aucune variable à lier
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM client");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /**
     * Crée un client par son ID. Icic le client est représenté par un tableau associatif. En pratique, on utiliserait un objet Client.
     */
    public function createClient(Client $unClient): int
    {
        $query = "INSERT INTO client (nom, prenom, email, telephone) VALUES (:nom, :prenom, :email, :telephone)";
        $stmt = SQL::getPdo()->prepare($query);
        $stmt->execute([
            ':nom' => $unClient->getNom(),
            ':prenom' => $unClient->getPrenom(),
            ':email' => $unClient->getEmail(),
            ':telephone' => $unClient->getTelephone()
        ]);
        return (int)SQL::getPdo()->lastInsertId();
    }
}