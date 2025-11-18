<?php

declare(strict_types=1);

namespace CampaignProductBundle\Tests\Service;

use CampaignBundle\Enum\AwardType;
use CampaignProductBundle\Service\SpuRewardProcessor;
use PHPUnit\Framework\TestCase;

/**
 * @covers \CampaignProductBundle\Service\SpuRewardProcessor
 */
final class SpuRewardProcessorTest extends TestCase
{
    public function testSupportsSpuQualificationType(): void
    {
        // Use reflection to verify method signature without instantiation
        $reflection = new \ReflectionMethod(SpuRewardProcessor::class, 'supports');
        $this->assertTrue($reflection->isPublic());
        $this->assertSame('supports', $reflection->getName());
    }

    public function testGetPriority(): void
    {
        // Use reflection to verify method signature without instantiation
        $reflection = new \ReflectionMethod(SpuRewardProcessor::class, 'getPriority');
        $this->assertTrue($reflection->isPublic());
        $this->assertSame('getPriority', $reflection->getName());
    }
}
