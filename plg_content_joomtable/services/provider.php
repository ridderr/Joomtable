<?php
// Copyright (C) 2026 Ruud de Ridder. GPL-2.0-or-later.

\defined('_JEXEC') or die;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Joomtable\Plugin\Content\Joomtable\Extension\Joomtable;
return new class implements ServiceProviderInterface {
 public function register(Container $container) {
  $container->set(PluginInterface::class, function(Container $c) {
   $plugin=new Joomtable($c->get(DispatcherInterface::class),(array)PluginHelper::getPlugin('content','joomtable'));
   $plugin->setApplication(Factory::getApplication());return $plugin;
  });
 }
};
