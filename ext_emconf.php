<?php

declare(strict_types=1);

// Compatibility and listing metadata for Classic installs and TER.
$EM_CONF[$_EXTKEY] = [
    'title' => 'Universally - AI Translation',
    'description' => 'Translate public TYPO3 pages and add a language switcher with Universally.',
    'category' => 'fe',
    'author' => 'Universally',
    'author_email' => 'support@universally.com',
    'author_company' => 'Universally',
    'state' => 'stable',
    'version' => '1.0.0',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-13.4.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
