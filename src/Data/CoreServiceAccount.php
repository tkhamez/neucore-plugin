<?php

declare(strict_types=1);

namespace Neucore\Plugin\Data;

class CoreServiceAccount
{
    public function __construct(
        public readonly int $serviceId,
        public readonly string $serviceName,
        public readonly int $playerId,
        public readonly int $characterId,
        public readonly ?string $username,
        public readonly ?string $status,
        public readonly ?string $name,
    ) {}
}
