<?php

declare(strict_types=1);

defined('TYPO3') or die();

return [
    'ctrl' => [
        'title' => 'LLL:EXT:remote_jobs/Resources/Private/Language/locallang.xlf:tx_remotejobs_domain_model_job',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'cruser_id' => 'cruser_id',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],

        'searchFields' => 'title,contact,meta_description,meta_keywords,description,publication_link,application_deadline',
        'iconfile' => 'EXT:remote_jobs/Resources/Public/Icons/xing-brands-solid-full.svg',
    ],

    'types' => [
        '1' => [
            'showitem' => '
                title,
                contact,
                contact_phone,
                description,
                publication_link,

                --div--;Meta,
                    meta_description,
                    meta_keywords,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
                    sys_language_uid, l10n_parent, l10n_diffsource,
                --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.access,
                    hidden, starttime, endtime
            ',
        ],
    ],

    'columns' => [

        'sys_language_uid' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.language',
            'config' => [
                'type' => 'language',
            ],
        ],

        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.l18n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_remotejobs_domain_model_job',
                'foreign_table_where' =>
                    'AND tx_remotejobs_domain_model_job.pid=###CURRENT_PID### 
             AND tx_remotejobs_domain_model_job.sys_language_uid IN (-1,0)',
                'default' => 0,
            ],
        ],


        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],

        'hidden' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.hidden',
            'config' => [
                'type' => 'check',
            ],
        ],

        'starttime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.starttime',
            'config' => [
                'type' => 'input',
                'renderType' => 'inputDateTime',
                'eval' => 'datetime',
                'default' => 0,
            ],
        ],

        'endtime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.endtime',
            'config' => [
                'type' => 'input',
                'renderType' => 'inputDateTime',
                'eval' => 'datetime',
                'default' => 0,
                'range' => [
                    'upper' => 2145916800,
                ],
            ],
        ],


        'title' => [
            'label' => 'Titel',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'eval' => 'trim,required',
            ],
        ],

        'contact' => [
            'label' => 'Kontakttext',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'eval' => 'trim',
            ],
        ],

        'contact_phone' => [
            'label' => 'Telefon',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],

        'meta_description' => [
            'label' => 'Meta Description',
            'config' => [
                'type' => 'input',
                'size' => 80,
                'eval' => 'trim',
            ],
        ],

        'meta_keywords' => [
            'label' => 'Meta Keywords',
            'config' => [
                'type' => 'input',
                'size' => 80,
                'eval' => 'trim',
            ],
        ],

        'description' => [
            'label' => 'Beschreibung',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
                'rows' => 15,
            ],
        ],
        'publication_link' => [
            'exclude' => true,
            'label' => 'Publication Link',
            'config' => [
                'type' => 'input',
                'renderType' => 'inputLink',
                'eval' => 'trim',
            ],
        ],
        'application_deadline' => [
            'exclude' => true,
            'label' => 'Bewerbungsfrist',
            'config' => [
                'type' => 'input',
                'renderType' => 'inputDateTime',
                'eval' => 'datetime',
                'default' => 0,
            ],
        ],

    ],
];
