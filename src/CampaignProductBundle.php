<?php

declare(strict_types=1);

namespace CampaignProductBundle;

use CampaignBundle\CampaignBundle;
use Symfony\Component\HttpKernel\Bundle\Bundle;
use Tourze\BundleDependency\BundleDependencyInterface;
use Tourze\ProductCoreBundle\ProductCoreBundle;
use Tourze\SpecialOrderBundle\SpecialOrderBundle;

/**
 * 活动商品资格扩展 Bundle
 *
 * 为 campaign-bundle 提供商品购买资格类型的奖励处理能力。
 *
 * 功能：
 * - 处理 AwardType::SKU_QUALIFICATION 类型的奖励（单品资格）
 * - 处理 AwardType::SPU_QUALIFICATION 类型的奖励（商品组资格）
 * - 自动创建特价订单机会（OfferChance）
 * - 检查商品库存
 * - 记录订单机会 ID
 *
 * 依赖：
 * - campaign-bundle：核心活动管理
 * - product-core-bundle：商品系统
 * - special-order-bundle：特价订单系统
 */
final class CampaignProductBundle extends Bundle implements BundleDependencyInterface
{
    public static function getBundleDependencies(): array
    {
        return [
            CampaignBundle::class => ['all' => true],
            ProductCoreBundle::class => ['all' => true],
            SpecialOrderBundle::class => ['all' => true],
        ];
    }
}
