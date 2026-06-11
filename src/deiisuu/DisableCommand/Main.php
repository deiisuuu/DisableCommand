<?php 

namespace deiisuu\DisableCommand;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;

class Main extends PluginBase {
    private Config $config;

    protected function onEnable(): void {
        $this->saveResource("config.yml");
        $this->config = new Config($this->getDataFolder() . "config.yml", Config::YAML);
        $commands = $this->config->get("commands");
        if ($commands !== null) {
            foreach ($commands as $cmd) {
                $command = $this->getServer()->getCommandMap()->getCommand($cmd);
                if ($command !== null) {
                    $this->getServer()->getCommandMap()->unregister($command);
                }
            }
        }
    }
}