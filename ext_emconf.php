<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Tientry',
    'description' => 'Wallet-ready tickets for TYPO3 events: registers Powermail form submissions and sf_event_mgt registrations as attendees in Tientry (tientry.eu) and shows the Google Wallet pass and PDF ticket on the website and in the emails.',
    'category' => 'plugin',
    'author' => 'Plamen Petkov',
    'author_email' => 'mcplamen@gmail.com',
    'author_company' => 'Tientry',
    'state' => 'beta',
    'version' => '1.13.2',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.4.99',
            'typo3' => '13.4.0-13.4.99',
            'frontend' => '13.4.0-13.4.99',
        ],
        'conflicts' => [],
        'suggests' => [
            'powermail' => '13.0.0-13.99.99',
            'sf_event_mgt' => '8.6.0-8.99.99',
        ],
    ],
    'autoload' => [
        'psr-4' => [
            'Tientryteam\\Tientry\\' => 'Classes',
        ],
    ],
];
