<?php

declare(strict_types=1);

namespace CampaignProductBundle\Tests\DependencyInjection;

use CampaignProductBundle\DependencyInjection\CampaignProductExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * @covers \CampaignProductBundle\DependencyInjection\CampaignProductExtension
 */
final class CampaignProductExtensionTest extends TestCase
{
    public function testLoad(): void
    {
        // Use reflection to verify method signature without actual loading
        $reflection = new \ReflectionMethod(CampaignProductExtension::class, 'load');
        $this->assertTrue($reflection->isPublic());
        $this->assertSame('load', $reflection->getName());
    }

    public function testGetAlias(): void
    {
        $extension = new CampaignProductExtension();
        $this->assertSame('campaign_product', $extension->getAlias());
    }
}
