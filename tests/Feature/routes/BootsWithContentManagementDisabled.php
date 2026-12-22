<?php

/** @noinspection PhpUndefinedClassInspection */

namespace Tests\Feature\routes;

use Illuminate\Foundation\Application;

trait BootsWithContentManagementDisabled
{
    private const array MANAGEMENT_ENVIRONMENT_VARIABLES = [
        'ST_ENABLE_BLOG_MANAGEMENT',
        'ST_ENABLE_PROJECT_MANAGEMENT',
        'ST_ENABLE_PAGE_MANAGEMENT',
    ];

    public function createApplication(): Application
    {
        /** @var array<string, array{process: string|false, hasEnvironment: bool, environment: mixed, hasServer: bool, server: mixed}> $previousValues */
        $previousValues = [];

        foreach (self::MANAGEMENT_ENVIRONMENT_VARIABLES as $environmentVariable) {
            $previousValues[$environmentVariable] = [
                'process' => getenv($environmentVariable),
                'hasEnvironment' => array_key_exists($environmentVariable, $_ENV),
                'environment' => $_ENV[$environmentVariable] ?? null,
                'hasServer' => array_key_exists($environmentVariable, $_SERVER),
                'server' => $_SERVER[$environmentVariable] ?? null,
            ];

            putenv($environmentVariable.'=false');
            $_ENV[$environmentVariable] = 'false';
            $_SERVER[$environmentVariable] = 'false';
        }

        try {
            return parent::createApplication();
        } finally {
            foreach ($previousValues as $environmentVariable => $previousValue) {
                if ($previousValue['process'] === false) {
                    putenv($environmentVariable);
                } else {
                    putenv($environmentVariable.'='.$previousValue['process']);
                }

                if ($previousValue['hasEnvironment']) {
                    $_ENV[$environmentVariable] = $previousValue['environment'];
                } else {
                    unset($_ENV[$environmentVariable]);
                }

                if ($previousValue['hasServer']) {
                    $_SERVER[$environmentVariable] = $previousValue['server'];
                } else {
                    unset($_SERVER[$environmentVariable]);
                }
            }
        }
    }
}
