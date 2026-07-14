<?php

/*
 | Configuration d'authentification de StockFactPME.
 |
 | Ce fichier remplace le config/auth.php par defaut de Laravel. La seule
 | difference est le modele du fournisseur "users" : on pointe vers
 | App\Models\Utilisateur (table utilisateurs) au lieu de App\Models\User.
 | A copier dans le dossier config du projet Laravel.
 */

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\Utilisateur::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
