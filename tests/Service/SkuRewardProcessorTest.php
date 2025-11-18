<?php

declare(strict_types=1);

namespace CampaignProductBundle\Tests\Service;

use CampaignBundle\Enum\AwardType;
use CampaignProductBundle\Service\SkuRewardProcessor;
use PHPUnit\Framework\TestCase;

/**
 * @covers \CampaignProductBundle\Service\SkuRewardProcessor
 */
final class SkuRewardProcessorTest extends TestCase
{
    public function testSupportsSkuQualificationType(): void
    {
        $skuLoader = $this->createMock(\Tourze\ProductServiceContracts\SkuLoaderInterface::class);
        $entityManager = $this->createMock(\Doctrine\ORM\EntityManagerInterface::class);
        $logger = $this->createMock(\Psr\Log\LoggerInterface::class);
        $stockCalculator = $this->createMock(\Tourze\StockManageBundle\Service\StockCalculator::class);

        $processor = new SkuRewardProcessor($skuLoader, $entityManager, $logger, $stockCalculator);

        $this->assertTrue($processor->supports(AwardType::SKU_QUALIFICATION));
        $this->assertFalse($processor->supports(AwardType::SPU_QUALIFICATION));
    }

    public function testGetPriority(): void
    {
        $skuLoader = $this->createMock(\Tourze\ProductServiceContracts\SkuLoaderInterface::class);
        $entityManager = $this->createMock(\Doctrine\ORM\EntityManagerInterface::class);
        $logger = $this->createMock(\Psr\Log\LoggerInterface::class);
        $stockCalculator = $this->createMock(\Tourze\StockManageBundle\Service\StockCalculator::class);

        $processor = new SkuRewardProcessor($skuLoader, $entityManager, $logger, $stockCalculator);

        $this->assertSame(0, $processor->getPriority());
    }
}
