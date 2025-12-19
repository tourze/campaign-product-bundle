<?php

declare(strict_types=1);

namespace CampaignProductBundle\Service;

use CampaignBundle\Contract\RewardProcessorInterface;
use CampaignBundle\Entity\Award;
use CampaignBundle\Entity\Reward;
use CampaignBundle\Enum\AwardType;
use CampaignBundle\Exception\InsufficientStockException;
use Doctrine\ORM\EntityManagerInterface;
use Monolog\Attribute\WithMonologChannel;
use Psr\Log\LoggerInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Tourze\ProductCoreBundle\Entity\Sku;
use Tourze\ProductCoreBundle\Service\SpuService;
use Tourze\SpecialOrderBundle\Entity\OfferChance;
use Tourze\SpecialOrderBundle\Entity\OfferSku;
use Tourze\StockManageBundle\Service\StockCalculator;

/**
 * SPU 资格奖励处理器
 *
 * 负责处理活动中 SPU 购买资格类型的奖励发放。
 *
 * 处理流程：
 * 1. 从 Award 值中获取 SPU ID
 * 2. 加载 SPU 实体
 * 3. 获取 SPU 的第一个 SKU
 * 4. 检查 SKU 库存
 * 5. 创建 OfferChance（特价订单机会）
 * 6. 关联 OfferSku
 * 7. 将 OfferChance ID 记录到 Reward 的 sn 字段
 *
 * @see \CampaignBundle\Enum\AwardType::SPU_QUALIFICATION
 */
#[WithMonologChannel(channel: 'campaign_product')]
final readonly class SpuRewardProcessor implements RewardProcessorInterface
{
    public function __construct(
        private SpuService $spuService,
        private EntityManagerInterface $entityManager,
        private LoggerInterface $logger,
        private StockCalculator $stockCalculator,
    ) {
    }

    public function supports(AwardType $type): bool
    {
        return AwardType::SPU_QUALIFICATION === $type;
    }

    public function process(UserInterface $user, Award $award, Reward $reward): void
    {
        $spuId = $award->getValue();

        try {
            // 1. 加载 SPU
            $spu = $this->spuService->findValidSpuById($spuId);
            if (null === $spu) {
                throw new \RuntimeException(sprintf('SPU not found: %s', $spuId));
            }

            // 2. 获取 SPU 的第一个 SKU
            $sku = $spu->getSkus()->first();
            if (false === $sku || !is_object($sku)) {
                throw new \RuntimeException(sprintf('No SKU found for SPU: %s', $spuId));
            }
            assert($sku instanceof Sku, 'SKU must be an instance of Sku entity');

            // 3. 检查库存
            $stock = $this->stockCalculator->getValidStock($sku);
            if ($stock <= 0) {
                throw new InsufficientStockException('商品库存不足');
            }

            // 4. 创建优惠机会
            $offerChance = $this->createOfferChance($user, $award, $sku);

            // 5. 记录 OfferChance ID
            $offerChanceId = $offerChance->getId();
            if (null !== $offerChanceId) {
                $reward->setSn($offerChanceId);
            }

            $this->logger->info('SPU qualification reward created successfully', [
                'spu_id' => $spuId,
                'sku_id' => $sku->getId(),
                'user_id' => $user->getUserIdentifier(),
                'offer_chance_id' => $offerChanceId,
                'campaign_id' => $award->getCampaign()->getId(),
                'award_id' => $award->getId(),
            ]);
        } catch (\Throwable $exception) {
            $this->logger->error('Failed to create SPU qualification reward', [
                'spu_id' => $spuId,
                'user_id' => $user->getUserIdentifier(),
                'campaign_id' => $award->getCampaign()->getId(),
                'award_id' => $award->getId(),
                'exception' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            // 重新抛出异常，让上层处理
            throw $exception;
        }
    }

    public function getPriority(): int
    {
        return 0;
    }

    /**
     * 创建优惠机会
     */
    private function createOfferChance(UserInterface $user, Award $award, Sku $sku): OfferChance
    {
        $campaign = $award->getCampaign();

        // 创建 OfferChance
        $offerChance = new OfferChance();
        $offerChance->setTitle(sprintf(
            '%s赠送SPU资格[%s]',
            $campaign->getName(),
            $award->getValue()
        ));
        $offerChance->setUser($user);
        $offerChance->setStartTime(new \DateTimeImmutable());

        $endTime = $campaign->getEndTime();
        if (null !== $endTime) {
            $offerChance->setEndTime($endTime);
        }
        $offerChance->setValid(true);

        // 创建 OfferSku
        $offerSku = new OfferSku();
        $offerSku->setChance($offerChance);
        $offerSku->setSku($sku);
        $offerSku->setQuantity(1);

        // 持久化
        $this->entityManager->persist($offerChance);
        $this->entityManager->persist($offerSku);
        $this->entityManager->flush();

        return $offerChance;
    }
}
