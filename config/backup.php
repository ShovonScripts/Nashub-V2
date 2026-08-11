<?php

return [
    'database' => [
        'enabled' => env('BACKUP_DATABASE_ENABLED', true),
        'retention_days' => env('BACKUP_RETENTION_DAYS', 7),
        'compress' => env('BACKUP_COMPRESS', true),
        'path' => env('BACKUP_PATH', storage_path('backups/database')),
    ],
];
