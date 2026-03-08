<?php

namespace alvin0319\CustomItemLoader\blocks;

use alvin0319\CustomItemLoader\CustomItems;
use customiesdevs\customies\block\CustomiesBlockFactory;
use pocketmine\block\Opaque;
use pocketmine\block\utils\FortuneDropHelper;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class TopazOre extends Opaque {

	public function getDropsForCompatibleTool(Item $item) : array {
		return [
			CustomItems::TOPAZ()->setCustomName("Topaz")->setCount(FortuneDropHelper::discrete($item, 4, 5))
		];
	}

	public function isAffectedBySilkTouch() : bool {
		return true;
	}

}