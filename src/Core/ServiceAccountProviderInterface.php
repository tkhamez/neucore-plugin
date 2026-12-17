<?php

/** @noinspection PhpUnused */

declare(strict_types=1);

namespace Neucore\Plugin\Core;

use Neucore\Plugin\Data\CoreServiceAccount;

/**
 * Returns service accounts of all active plugins for a player.
 */
interface ServiceAccountProviderInterface
{
    /**
     * Returns the service accounts of all active plugins for the player.
     *
     * @return CoreServiceAccount[]|null
     */
    public function getServiceAccounts(int $playerId): ?array;
}
