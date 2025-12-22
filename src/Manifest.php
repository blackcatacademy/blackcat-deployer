<?php

declare(strict_types=1);

namespace BlackCat\Deployer;

/**
 * Auto-generated descriptor stub to anchor blackcat-deployer source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-deployer';

    /**
     * @return array{repository:string,role:string,integrations:string,status:string}
     */
    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Deployment orchestration.',
            'integrations' => 'Terraform/Helm automation for module stacks; integrates with installer + AI flows.',
            'status' => 'bootstrap',
        ];
    }
}
