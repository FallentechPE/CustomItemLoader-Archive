<?php

namespace alvin0319\CustomItemLoader\blocks;

use alvin0319\CustomItemLoader\CustomItems;
use customiesdevs\customies\block\CustomiesBlockFactory;
use pocketmine\block\Opaque;
use pocketmine\block\utils\FortuneDropHelper;
use pocketmine\item\Item;

class ZincOre extends Opaque {

	public function getDropsForCompatibleTool(Item $item) : array {
		return [
			CustomItems::ZINC_INGOT()->setCustomName("Zinc Ingot")->setCount(FortuneDropHelper::discrete($item, 4, 5))
		];	}

	public function isAffectedBySilkTouch() : bool {
		return true;
	}

}