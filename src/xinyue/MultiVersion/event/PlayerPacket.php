<?php

namespace xinyue\MultiVersion\event;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;

class PlayerPacket implements Listener
{
    public function onJoin(PlayerJoinEvent $event) {
        $player = $event->getPlayer();
    }
}