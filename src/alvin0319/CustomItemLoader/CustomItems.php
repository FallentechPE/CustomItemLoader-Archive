<?php

namespace alvin0319\CustomItemLoader;

use alvin0319\CustomItemLoader\item\book\AncientBook;
use alvin0319\CustomItemLoader\item\book\CommonBook;
use alvin0319\CustomItemLoader\item\book\ExclusiveBook;
use alvin0319\CustomItemLoader\item\book\LegendaryBook;
use alvin0319\CustomItemLoader\item\book\MysticBook;
use alvin0319\CustomItemLoader\item\book\RareBook;
use alvin0319\CustomItemLoader\item\book\SpecialBook;
use alvin0319\CustomItemLoader\item\book\VaultedBook;
use alvin0319\CustomItemLoader\item\key\CeKey;
use alvin0319\CustomItemLoader\item\key\CeToolKey;
use alvin0319\CustomItemLoader\item\key\CommonKey;
use alvin0319\CustomItemLoader\item\key\LegendaryKey;
use alvin0319\CustomItemLoader\item\key\MysticKey;
use alvin0319\CustomItemLoader\item\key\RareKey;
use alvin0319\CustomItemLoader\item\key\VeKey;
use alvin0319\CustomItemLoader\item\key\VeToolKey;
use alvin0319\CustomItemLoader\item\key\VoteKey;
use customiesdevs\customies\item\CustomiesItemFactory;
use pocketmine\item\Item;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\StringToItemParser;
use pocketmine\utils\CloningRegistryTrait;


/**
 * This doc-block is generated automatically, do not modify it manually.
 * This must be regenerated whenever registry members are added, removed or changed.
 * @see build/generate-registry-annotations.php
 * @generate-registry-docblock
 *
 * @method static VaultedBook VAULTED_BOOK()
 * @method static CommonBook COMMON_BOOK()
 * @method static RareBook RARE_BOOK()
 * @method static LegendaryBook LEGENDARY_BOOK()
 * @method static ExclusiveBook EXCLUSIVE_BOOK()
 * @method static AncientBook ANCIENT_BOOK()
 * @method static MysticBook MYSTIC_BOOK()
 * @method static SpecialBook SPECIAL_BOOK()
 * @method static VoteKey VOTE_KEY()
 * @method static CommonKey COMMON_KEY()
 * @method static RareKey RARE_KEY()
 * @method static LegendaryKey LEGENDARY_KEY()
 * @method static MysticKey MYSTIC_KEY()
 * @method static VeKey VE_KEY()
 * @method static CeKey CE_KEY()
 */
final class CustomItems {
	use CloningRegistryTrait;

	protected static function register(string $name, Item $item): void {
		self::_registryRegister($name, $item);
	}

	private static function registerCustomItem(string $id, string $class, ?string $name = null, ?string $exceptionId = null, ?int $typeId = null): void {
		$identifier = "skyblock:" . $id;
		CustomiesItemFactory::getInstance()->registerItem($class, $identifier, $name ?? $id, $typeId);
		$item = CustomiesItemFactory::getInstance()->get($identifier);
		StringToItemParser::getInstance()->register($exceptionId ?? $id, fn() => clone $item);
		self::_registryRegister($exceptionId ?? $id, $item);
	}

	public static function getAll(): array {
		$result = self::_registryGetAll();
		return $result;
	}

	protected static function setup(): void {
		self::registerCustomItem("vaulted_book", VaultedBook::class);
		self::registerCustomItem("common_book", CommonBook::class);
		self::registerCustomItem("rare_book", RareBook::class);
		self::registerCustomItem("legendary_book", LegendaryBook::class);
		self::registerCustomItem("exclusive_book", ExclusiveBook::class);
		self::registerCustomItem("ancient_book", AncientBook::class);
		self::registerCustomItem("mystic_book", MysticBook::class);
		self::registerCustomItem("special_book", SpecialBook::class);

		self::registerCustomItem("vote_key", VoteKey::class);
		self::registerCustomItem("common_key", CommonKey::class);
		self::registerCustomItem("rare_key", RareKey::class);
		self::registerCustomItem("legendary_key", LegendaryKey::class);
		self::registerCustomItem("mystic_key", MysticKey::class);
		self::registerCustomItem("ce_key", CeKey::class);
		self::registerCustomItem("ve_key", VeKey::class);
		self::registerCustomItem("ce_toolkey", CeToolKey::class);
		self::registerCustomItem("ve_toolkey", VeToolKey::class);
	}

	static function isBook($typeId): bool {
		if ($typeId === ItemTypeIds::ENCHANTED_BOOK or
			$typeId === CustomItems::COMMON_BOOK()->getTypeId() or
			$typeId === CustomItems::RARE_BOOK()->getTypeId() or
			$typeId === CustomItems::LEGENDARY_BOOK()->getTypeId() or
			$typeId === CustomItems::EXCLUSIVE_BOOK()->getTypeId() or
			$typeId === CustomItems::ANCIENT_BOOK()->getTypeId() or
			$typeId === CustomItems::VAULTED_BOOK()->getTypeId()
		) {
			return true;
		}
		return false;
	}

}