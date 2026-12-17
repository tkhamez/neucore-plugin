<?php

declare(strict_types=1);

namespace Neucore\Plugin\Tests\Data;

use Neucore\Plugin\Data\CoreServiceAccount;
use PHPUnit\Framework\TestCase;

class CoreServiceAccountTest extends TestCase
{
    public function testConstruct()
    {
        $serviceAccount1 = new CoreServiceAccount(
            1,
            'service name',
            2,
            300,
            'username',
            'status',
            'name',
        );
        $this->assertSame(1, $serviceAccount1->serviceId);
        $this->assertSame('service name', $serviceAccount1->serviceName);
        $this->assertSame(2, $serviceAccount1->playerId);
        $this->assertSame(300, $serviceAccount1->characterId);
        $this->assertSame('username', $serviceAccount1->username);
        $this->assertSame('status', $serviceAccount1->status);
        $this->assertSame('name', $serviceAccount1->name);

        $serviceAccount2 = new CoreServiceAccount(
            10,
            'service name 10',
            20,
            3000,
            null,
            null,
            null,
        );
        $this->assertSame(10, $serviceAccount2->serviceId);
        $this->assertSame('service name 10', $serviceAccount2->serviceName);
        $this->assertSame(20, $serviceAccount2->playerId);
        $this->assertSame(3000, $serviceAccount2->characterId);
        $this->assertNull($serviceAccount2->username);
        $this->assertNull($serviceAccount2->status);
        $this->assertNull($serviceAccount2->name);
    }
}
