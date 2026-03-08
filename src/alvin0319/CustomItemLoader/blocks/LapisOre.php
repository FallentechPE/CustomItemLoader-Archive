<?php

namespace alvin0319\CustomItemLoader\blocks;

use customiesdevs\customies\block\CustomiesBlockFactory;
use pocketmine\block\Opaque;
use pocketmine\block\utils\FortuneDropHelper;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class LapisOre extends Opaque {

	public function getDropsForCompatibleTool(Item $item) : array {
		return [
			VanillaItems::LAPIS_LAZULI()->setCount(FortuneDropHelper::weighted($item, min: 4, maxBase: 9))
		];	}

	public function isAffectedBySilkTouch() : bool {
		return true;
	}


}