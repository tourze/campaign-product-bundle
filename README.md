# Campaign Product Bundle

[English](README.md) | [中文](README.zh-CN.md)

商品资格奖励扩展包，为 `campaign-bundle` 提供商品购买资格类型的活动奖励支持。

## 功能

- ✅ 处理 `AwardType::SKU_QUALIFICATION` 类型的活动奖励（单品资格）
- ✅ 处理 `AwardType::SPU_QUALIFICATION` 类型的活动奖励（商品组资格）
- ✅ 自动创建特价订单机会（OfferChance）
- ✅ 自动检查商品库存
- ✅ 记录订单机会 ID
- ✅ 完整的日志记录

## 安装

```bash
composer require tourze/campaign-product-bundle
```

## 使用

### 1. 注册 Bundle

在 `config/bundles.php` 中添加：

```php
return [
    // ...
    CampaignProductBundle\CampaignProductBundle::class => ['all' => true],
];
```

### 2. 创建 SKU 资格活动奖励

```php
use CampaignBundle\Entity\Campaign;
use CampaignBundle\Entity\Award;
use CampaignBundle\Enum\AwardType;

$campaign = new Campaign();
$campaign->setCode('SKU2024');
$campaign->setName('SKU资格奖励活动');

$award = new Award();
$award->setCampaign($campaign);
$award->setEvent('join');
$award->setType(AwardType::SKU_QUALIFICATION);
$award->setValue('SKU001'); // SKU 标识
$award->setPrizeQuantity(100);

// 保存到数据库
$entityManager->persist($campaign);
$entityManager->persist($award);
$entityManager->flush();
```

### 3. 创建 SPU 资格活动奖励

```php
use CampaignBundle\Entity\Award;
use CampaignBundle\Enum\AwardType;

$award = new Award();
$award->setCampaign($campaign);
$award->setEvent('join');
$award->setType(AwardType::SPU_QUALIFICATION);
$award->setValue('123'); // SPU ID
$award->setPrizeQuantity(100);

// 保存到数据库
$entityManager->persist($award);
$entityManager->flush();
```

### 4. 自动发放

当用户参与活动并获得奖励时，系统会自动：
1. 加载 SKU/SPU 实体
2. 检查商品库存
3. 创建 OfferChance（特价订单机会）
4. 关联 OfferSku
5. 记录 OfferChance ID 到 Reward 的 `sn` 字段

## 架构

### 核心类

- `SkuRewardProcessor`：处理 SKU 资格奖励
- `SpuRewardProcessor`：处理 SPU 资格奖励

### 处理流程

#### SKU 资格处理流程

```
CampaignService::rewardUser()
    ↓
CampaignRewardProcessorService::processRewardByType()
    ↓
RewardProcessorRegistry::getProcessor(AwardType::SKU_QUALIFICATION)
    ↓
SkuRewardProcessor::process()
    ↓
SkuLoader::loadSkuByIdentifier()
    ↓
createOfferChance() → EntityManager::persist()
```

#### SPU 资格处理流程

```
CampaignService::rewardUser()
    ↓
CampaignRewardProcessorService::processRewardByType()
    ↓
RewardProcessorRegistry::getProcessor(AwardType::SPU_QUALIFICATION)
    ↓
SpuRewardProcessor::process()
    ↓
SpuService::findValidSpuById() → getSku s()->first()
    ↓
createOfferChance() → EntityManager::persist()
```

### 依赖关系

```
campaign-product-bundle
├── campaign-bundle (核心活动管理)
├── product-core-bundle (商品系统)
├── product-service-contracts (商品服务契约)
└── special-order-bundle (特价订单系统)
```

## 数据模型

### OfferChance（优惠机会）

- `title`：标题（格式：{活动名称}赠送SKU/SPU资格[{标识}]）
- `user`：用户
- `startTime`：开始时间（即时生效）
- `endTime`：结束时间（继承活动结束时间）
- `valid`：是否有效

### OfferSku（优惠商品）

- `chance`：关联的 OfferChance
- `sku`：关联的 SKU
- `quantity`：数量（默认 1）

## 日志

处理器会记录详细的日志信息：

**SKU 资格成功日志**：
```
[info] SKU qualification reward created successfully
{
  "sku_identifier": "SKU001",
  "user_id": 12345,
  "offer_chance_id": "987",
  "campaign_id": 1,
  "award_id": 10
}
```

**SPU 资格成功日志**：
```
[info] SPU qualification reward created successfully
{
  "spu_id": "123",
  "sku_id": "456",
  "user_id": 12345,
  "offer_chance_id": "987",
  "campaign_id": 1,
  "award_id": 10
}
```

**失败日志**：
```
[error] Failed to create SKU qualification reward
{
  "sku_identifier": "SKU001",
  "user_id": 12345,
  "campaign_id": 1,
  "award_id": 10,
  "exception": "商品库存不足",
  "trace": "..."
}
```

## 异常处理

- `InsufficientStockException`：商品库存不足时抛出
- `\RuntimeException`：SKU/SPU 不存在时抛出
- 其他异常会被记录并重新抛出，由上层处理

## 扩展

### 自定义 SKU 处理器

如果需要自定义 SKU 资格发放逻辑，可以创建自己的处理器并设置更高的优先级：

```php
class CustomSkuRewardProcessor implements RewardProcessorInterface
{
    public function supports(AwardType $type): bool
    {
        return AwardType::SKU_QUALIFICATION === $type;
    }

    public function process(UserInterface $user, Award $award, Reward $reward): void
    {
        // 自定义逻辑
    }

    public function getPriority(): int
    {
        return 10; // 高于默认的 0
    }
}
```

### 批量资格发放

如果需要一次发放多个 SKU 资格，可以修改 `createOfferChance()` 方法中的 `quantity` 参数。

## 许可证

MIT
