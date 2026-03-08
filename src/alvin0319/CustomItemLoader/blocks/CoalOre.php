<?php

namespace alvin0319\CustomItemLoader\blocks;

use pocketmine\block\Opaque;
use pocketmine\block\utils\FortuneDropHelper;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class CoalOre extends Opaque {

	public function getDropsForCompatibleTool(Item $item) : array {
		return [
			VanillaItems::COAL()->setCount(FortuneDropHelper::weighted($item, min: 1, maxBase: 1))
		];
	}

	public function isAffectedBySilkTouch() : bool {
		return true;
	}

}