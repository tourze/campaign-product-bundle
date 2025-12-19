<?php

declare(strict_types=1);

namespace CampaignProductBundle\Tests\DependencyInjection;

use CampaignProductBundle\DependencyInjection\CampaignProductExtension;
use PHPUnit\Framework\Attributes\CoversClass;
use Tourze\PHPUnitSymfonyUnitTest\AbstractDependencyInjectionExtensionTestCase;

/**
 * CampaignProductExtension 测试
 *
 * @internal
 */
#[CoversClass(CampaignProductExtension::class)]
final class CampaignProductExtensionTest extends AbstractDependencyInjectionExtensionTestCase
{
}
