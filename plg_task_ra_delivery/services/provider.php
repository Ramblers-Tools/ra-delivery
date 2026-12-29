<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Ramblers\Plugin\Task\Ra_delivery\Extension\Ra_delivery;

return new class () implements ServiceProviderInterface {

    public function register(Container $container) {
        $container->set(
                PluginInterface::class,
                function () {
                    $plugin = new Ra_delivery((array) PluginHelper::getPlugin('task', 'ra_delivery'));
                    $plugin->setApplication(Factory::getApplication());

                    return $plugin;
                }
        );
    }
};
