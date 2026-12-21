<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/v6.7/migrations.php');
    $rectorConfig->import(__DIR__ . '/v6.8/migrations.php');
    $rectorConfig->import(__DIR__ . '/v6.8/renaming.php');
    $rectorConfig->import(__DIR__ . '/v6.8/bc-changes.php');
};
