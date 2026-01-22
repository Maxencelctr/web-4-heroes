<?php

return [
    'db_host' => 'localhost',
    'db_name' => 'web4heroes',
    'db_user' => 'root',
    'db_pass' => '',
    'db_port' => 3306,
//    'tmdb_key' => 'VOTRE_CLE_API_V3_ICI',


    'smtp_host'   => 'sandbox.smtp.mailtrap.io', // Serveur SMTP
    'smtp_port'   => 2525,                       // Port (souvent 2525 ou 587)
    'smtp_user'   => '760ff7363adfab',           // Votre "Username" Mailtrap
    'smtp_pass'   => 'd6826b5e1df1d2',           // Votre "Password" Mailtrap
    // Sécurité SMTP: 'tls' (STARTTLS), 'ssl' (SMTPS), 'none' (pas de chiffrement)
    'smtp_secure' => 'tls',
    // Niveau de debug PHPMailer (0=off, 2=client+server recommandé en debug)
    'smtp_debug'  => 0,

    // Adresse qui apparaîtra comme expéditeur
    'site_email'  => 'contact@web-4-heros.com',  // Domaine fictif pour vos tests
    'site_name'   => 'Web 4 Heros',              // Nom affiché dans la boîte de réception
];

