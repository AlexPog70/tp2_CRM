<?php
declare(strict_types=1);

namespace controllers;

use controllers\base\WebController;
use models\ClientsModele;
use utils\Template;
use models\base\SQL;

class ClientController extends WebController
{
    private ClientsModele $clientModel;

    public function __construct()
    {
        $this->clientModel = new ClientsModele();
    }

    /**
     * Affiche la liste des clients
     */
    public function liste(int $page = 0): string
    {
        $limit = 10;
        $pdo = SQL::getPdo();
        $keyword = $_GET['q'] ?? "";

        
        // Calcul du nombre total de clients
        $totalClients = $this->clientModel->countAll($keyword ?: null);

        $totalPages = (int)ceil($totalClients / $limit);

        // Récupération des clients pour la page courante
        if (!empty($keyword)) {
            $clients = $this->clientModel->recherche($keyword, $limit, $page);
        } else {
            $clients = $this->clientModel->liste($limit, $page);
        }

        return Template::render(
            "views/liste/list-client.php",
            array("page" => $page,
            "clients" => $clients,
            "totalPages" => $totalPages,
            "totalClients" => $totalClients,
            "keyword" => $keyword)
        );
    }

    /**
     * Affiche la fiche d'un client
     */
    public function fiche(int $id): string
    {
        if ($id <= 0) {
            return Template::render("views/errors/400.php", array("message" => "ID de client invalide."));
        }

        $client = $this->clientModel->findById($id);
        if ($client === null) {
            return Template::render("views/errors/404.php", array("message" => "Client non trouvé."));
        }

        return Template::render("views/clients/fiche.php", array("client" => $client));
    }
}