<?php

namespace alvin0319\CustomItemLoader\blocks;

use customiesdevs\customies\block\CustomiesBlockFactory;
use pocketmine\block\Opaque;
use pocketmine\block\utils\FortuneDropHelper;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class EmeraldOre extends Opaque {

	public function getDropsForCompatibleTool(Item $item) : array {
		return [
			VanillaItems::EMERALD()->setCount(FortuneDropHelper::weighted($item, min: 1, maxBase: 1))
		];	}

	public function isAffectedBySilkTouch() : bool {
		return true;
	}


}