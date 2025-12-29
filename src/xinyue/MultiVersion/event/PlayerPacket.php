<?php

namespace xinyue\MultiVersion\event;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;

class PlayerPacket implements Listener
{
    public function onJoin(PlayerJoinEvent $event) {
        //TODO 处理P100至P102玩家进服的事件
    }
}