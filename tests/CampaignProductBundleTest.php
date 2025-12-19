<?php

declare(strict_types=1);

namespace CampaignProductBundle\Tests;

use CampaignProductBundle\CampaignProductBundle;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Tourze\PHPUnitSymfonyKernelTest\AbstractBundleTestCase;

/**
 * @internal
 */
#[CoversClass(CampaignProductBundle::class)]
#[RunTestsInSeparateProcesses]
final class CampaignProductBundleTest extends AbstractBundleTestCase
{
}
