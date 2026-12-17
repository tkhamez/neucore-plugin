<?php

declare(strict_types=1);

namespace Neucore\Plugin\Tests\Core;

use Neucore\Plugin\Core\ServiceAccountProviderInterface;
use PHPUnit\Framework\TestCase;

class ServiceAccountProviderInterfaceTest extends TestCase
{
    public function testGetServiceAccounts(): void
    {
        $method = new \ReflectionMethod(ServiceAccountProviderInterface::class, 'getServiceAccounts');
        $this->assertSame('array', $method->getReturnType()->getName());
        $this->assertTrue($method->getReturnType()->allowsNull());

        $params = $method->getParameters();
        $this->assertSame(1, count($params));
        $this->assertSame('int', $params[0]->getType()->getName());
    }
}
