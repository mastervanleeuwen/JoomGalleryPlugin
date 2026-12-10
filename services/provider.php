<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Content.joomgallery
 * @license     GNU General Public License version 3 or later
 */

\defined('_JEXEC') || die;

use Joomgallery\Plugin\Content\Joomgallery\Extension\JoomGalleryPlugin;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;

return new class () implements ServiceProviderInterface {
  public function register(Container $container): void
  {
    $container->set(
      PluginInterface::class,
      static function (Container $container) {
        $config = (array) PluginHelper::getPlugin('content', 'joomgallery');

        // Joomla 5 expects the dispatcher as first argument, Joomla 6 only the config.
        if (version_compare(JVERSION, '6.0', '<')) {
          $plugin = new JoomGalleryPlugin($container->get(DispatcherInterface::class), $config);
        }
        else {
          $plugin = new JoomGalleryPlugin($config);
        }

        $plugin->setApplication(Factory::getApplication());

        return $plugin;
      }
    );
  }
};
