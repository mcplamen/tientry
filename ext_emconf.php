<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Tientry',
    'description' => 'Register Powermail form submissions as attendees in Tientry (tientry.eu) and show the Google Wallet pass and PDF ticket on the thank-you page and in the emails.',
    'category' => 'plugin',
    'author' => 'Plamen Petkov',
    'author_email' => 'mcplamen@gmail.com',
    'author_company' => 'Tientry',
    'state' => 'stable',
    'version' => '1.0.0',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.4.99',
            'typo3' => '13.4.0-13.4.99',
            'frontend' => '13.4.0-13.4.99',
            'powermail' => '13.0.0-13.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
    'autoload' => [
        'psr-4' => [
            'Tientryteam\\Tientry\\' => 'Classes',
        ],
    ],
];
