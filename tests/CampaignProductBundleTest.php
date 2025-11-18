<?php

declare(strict_types=1);

namespace CampaignProductBundle\Tests;

use CampaignProductBundle\CampaignProductBundle;
use PHPUnit\Framework\TestCase;

/**
 * @covers \CampaignProductBundle\CampaignProductBundle
 */
final class CampaignProductBundleTest extends TestCase
{
    public function testBundleCanBeInstantiated(): void
    {
        $bundle = new CampaignProductBundle();
        $this->assertInstanceOf(CampaignProductBundle::class, $bundle);
    }

    public function testGetPath(): void
    {
        $bundle = new CampaignProductBundle();
        $path = $bundle->getPath();
        $this->assertStringContainsString('campaign-product-bundle', $path);
    }
}
