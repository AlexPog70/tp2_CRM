<?php

namespace routes;

use controllers\SampleWebController;
use routes\base\Route;
use utils\Template;
use controllers\ClientController;

class Web
{
    function __construct()
    {
        $main = new SampleWebController();
        $clientControleur = new \controllers\ClientController();

        // Appel la méthode « home » dans le contrôleur $main.
        Route::Add('/', [$main, 'home']);
        Route::Add('/exemple', [$main, 'exemple']);
        Route::Add('/exemple2/{parametre}', [$main, 'exemple']);

        // Appel la fonction inline dans le routeur.
        // Utile pour du code très simple, où un tes, l'utilisation d'un contrôleur est préférable.
        Route::Add('/about', function () {
            return Template::render('views/global/about.php');
        });

        // Partie ajoutée en premier - route avec paramètre
        Route::Add('/client/{id}', [$clientControleur, 'fiche']);

        // Partie ajoutée en deuxième - route pour la liste des clients
        Route::Add('/', [$clientControleur, 'liste']);

        // Partie ajoutée en troisième - route pour la fiche d'un client
        Route::Add('/clients/fiche/{id}', [$clientControleur, 'fiche']);

        //        Exemple de limitation d'accès à une page en fonction de la SESSION.
        //        if (SessionHelpers::isLogin()) {
        //            Route::Add('/logout', [$main, 'home']);
        //        }
    }
}

