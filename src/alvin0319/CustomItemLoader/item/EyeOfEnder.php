<?php

namespace alvin0319\CustomItemLoader\item;

use pocketmine\item\Item;

class EyeOfEnder extends Item
{

    /**
     * @return int
     */
    public function getMaxStackSize(): int
    {
        return 64;
    }
}