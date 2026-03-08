<?php

declare(strict_types=1);

namespace alvin0319\CustomItemLoader\item;

use Common\Main;
use pocketmine\item\Durable;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;

class Elytra extends Durable
{

    /**
     * @return int
     */
    public function getMaxStackSize(): int
    {
        return 1;
    }

    /**
     * @return int
     */
    public function getMaxDurability(): int
    {
        return 250;
    }

}