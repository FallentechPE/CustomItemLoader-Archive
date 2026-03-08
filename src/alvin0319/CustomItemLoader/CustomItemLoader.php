<?php

/*
 *    ____          _                  ___ _                 _                    _
 *   / ___|   _ ___| |_ ___  _ __ ___ |_ _| |_ ___ _ __ ___ | |    ___   __ _  __| | ___ _ __
 *  | |  | | | / __| __/ _ \| '_ ` _ \ | || __/ _ \ '_ ` _ \| |   / _ \ / _` |/ _` |/ _ \ '__|
 *  | |__| |_| \__ \ || (_) | | | | | || || ||  __/ | | | | | |__| (_) | (_| | (_| |  __/ |
 *   \____\__,_|___/\__\___/|_| |_| |_|___|\__\___|_| |_| |_|_____\___/ \__,_|\__,_|\___|_|
 *
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace alvin0319\CustomItemLoader;

use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\item\Item;
use pocketmine\item\LegacyStringToItemParser;
use pocketmine\item\StringToItemParser;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use pocketmine\world\format\io\GlobalItemDataHandlers;

class CustomItemLoader extends PluginBase {
	use SingletonTrait;

	public function onLoad() : void {
		self::setInstance($this);
	}

	protected function onEnable() : void {
		$this->init();
	}

	private function init() : void {
		$this->getServer()->getLogger()->info("§f=> §eRegistered §eitems! §f<=");


		/**Simply added so that legacy kits still work that use these ids*/
		LegacyStringToItemParser::getInstance()->addMapping("1001", "skyblock:vote_key");
		LegacyStringToItemParser::getInstance()->addMapping("1002", "skyblock:common_key");
		LegacyStringToItemParser::getInstance()->addMapping("1003", "skyblock:rare_key");
		LegacyStringToItemParser::getInstance()->addMapping("1004", "skyblock:legendary_key");
		LegacyStringToItemParser::getInstance()->addMapping("1005", "skyblock:mystic_key");
		LegacyStringToItemParser::getInstance()->addMapping("1006", "skyblock:ce_key");
		LegacyStringToItemParser::getInstance()->addMapping("1007", "skyblock:ve_key");
		LegacyStringToItemParser::getInstance()->addMapping("1008", "skyblock:ce_toolkey");
		LegacyStringToItemParser::getInstance()->addMapping("1009", "skyblock:ve_toolkey");

		LegacyStringToItemParser::getInstance()->addMapping("1011", "skyblock:vaulted_book");
		LegacyStringToItemParser::getInstance()->addMapping("1012", "skyblock:common_book");
		LegacyStringToItemParser::getInstance()->addMapping("1013", "skyblock:rare_book");
		LegacyStringToItemParser::getInstance()->addMapping("1014", "skyblock:legendary_book");
		LegacyStringToItemParser::getInstance()->addMapping("1015", "skyblock:exclusive_book");
		LegacyStringToItemParser::getInstance()->addMapping("1016", "skyblock:ancient_book");
	}

	private static function registerSimpleItem(string $id, Item $item, array $stringToItemParserNames) : void {
		GlobalItemDataHandlers::getDeserializer()->map($id, fn() => clone $item);
		GlobalItemDataHandlers::getSerializer()->map($item, fn() => new SavedItemData($id));
		foreach ($stringToItemParserNames as $name) {
			StringToItemParser::getInstance()->register($name, fn() => clone $item);
		}
	}
}
