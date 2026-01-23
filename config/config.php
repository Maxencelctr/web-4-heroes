<?php

return [
    'db_host' => 'localhost',
    'db_name' => 'web4heroes',
    'db_user' => 'root',
    'db_pass' => '',
    'db_port' => 3306,
    // Clés TMDB
    // Ancienne clé conservée pour compatibilité éventuelle
    'tmdb_key' => '4ce7a1278d9d47f9e0b13442ca6942cd',
    // Nouvelles clés attendues par App\Core\TmdbService
    'tmdb_api_key' => '4ce7a1278d9d47f9e0b13442ca6942cd',
    'tmdb_base_url' => 'https://api.themoviedb.org/3/',


    'smtp_host'   => 'sandbox.smtp.mailtrap.io', // Serveur SMTP
    'smtp_port'   => 2525,                       // Port
    'smtp_user'   => '760ff7363adfab',           // Votre "Username" Mailtrap
    'smtp_pass'   => 'd6826b5e1df1d2',           // Votre "Password" Mailtrap
    'smtp_secure' => 'tls',
    'smtp_debug'  => 0,


    'site_email'  => 'contact@web-4-heros.com',  // Domaine fictif pour vos tests
    'site_name'   => 'Web 4 Heros',              // Nom affiché dans la boîte de réception
];

