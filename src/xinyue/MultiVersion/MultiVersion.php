<?php
namespace xinyue\MultiVersion;
use pocketmine\event\Listener;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat;

/**
 * @author XinYue_Neko
 * @description 代理端
 */
class MultiVersion extends PluginBase
{
    //TODO 1.0.0 to 1.0.4 Protocol
    const OLD_PROTOCOL = [100, 101, 102];

    /**
     * Summary of onEnable
     * @return void
     */
    public function onEnable()
    {
        $this->getLogger()->info(TextFormat::AQUA."============plugin============");
        $this->getLogger()->info(TextFormat::AQUA."MultiVersion plugin enabled!");
        $this->getLogger()->info(TextFormat::AQUA."Author: NewmoonNeko");
        $this->getLogger()->info(TextFormat::AQUA."It's a MultiVersion for ");
        $this->getLogger()->info(TextFormat::AQUA."Minecraft:PE v1.0.0 to v1.0.9");
        $this->getLogger()->info(TextFormat::AQUA."==============================");
    }

}