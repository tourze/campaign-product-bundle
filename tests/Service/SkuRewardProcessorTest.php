<?php

declare(strict_types=1);

namespace CampaignProductBundle\Tests\Service;

use CampaignBundle\Enum\AwardType;
use CampaignProductBundle\Service\SkuRewardProcessor;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Tourze\PHPUnitSymfonyKernelTest\AbstractIntegrationTestCase;

/**
 * SkuRewardProcessor 集成测试
 *
 * 测试服务的初始化、依赖注入和方法功能验证
 *
 * @internal
 */
#[CoversClass(SkuRewardProcessor::class)]
#[RunTestsInSeparateProcesses]
final class SkuRewardProcessorTest extends AbstractIntegrationTestCase
{
    private SkuRewardProcessor $processor;

    protected function onSetUp(): void
    {
        // 从容器中获取服务 - 验证依赖注入正确
        $this->processor = self::getService(SkuRewardProcessor::class);
    }

    /**
     * 测试服务可以从容器获取
     */
    public function testServiceCanBeRetrievedFromContainer(): void
    {
        $this->assertInstanceOf(SkuRewardProcessor::class, $this->processor);
    }

    /**
     * 测试 supports 方法 - 支持 SKU_QUALIFICATION 类型
     */
    public function testSupportsSkuQualificationType(): void
    {
        $this->assertTrue($this->processor->supports(AwardType::SKU_QUALIFICATION));
    }

    /**
     * 测试 supports 方法 - 不支持 SPU_QUALIFICATION 类型
     */
    public function testDoesNotSupportSpuQualificationType(): void
    {
        $this->assertFalse($this->processor->supports(AwardType::SPU_QUALIFICATION));
    }

    /**
     * 测试 supports 方法 - 不支持 COUPON 类型
     */
    public function testDoesNotSupportCouponType(): void
    {
        $this->assertFalse($this->processor->supports(AwardType::COUPON));
    }

    /**
     * 测试 supports 方法 - 不支持 CREDIT 类型
     */
    public function testDoesNotSupportCreditType(): void
    {
        $this->assertFalse($this->processor->supports(AwardType::CREDIT));
    }

    /**
     * 测试 getPriority 方法
     */
    public function testGetPriority(): void
    {
        $this->assertSame(0, $this->processor->getPriority());
    }

    /**
     * 测试 process 方法签名
     * 验证方法存在且参数符合预期
     */
    public function testProcessMethodSignature(): void
    {
        $reflection = new \ReflectionMethod(SkuRewardProcessor::class, 'process');
        $parameters = $reflection->getParameters();

        $this->assertTrue($reflection->isPublic());
        $this->assertCount(3, $parameters);
        $this->assertEquals('user', $parameters[0]->getName());
        $this->assertEquals('award', $parameters[1]->getName());
        $this->assertEquals('reward', $parameters[2]->getName());

        // 验证返回类型
        $returnType = $reflection->getReturnType();
        $this->assertInstanceOf(\ReflectionNamedType::class, $returnType);
        $this->assertEquals('void', $returnType->getName());
    }
}
