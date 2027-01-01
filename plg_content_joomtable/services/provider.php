<?php
/**
 * Joomtable - Joomla extension.
 *
 * Copyright (C) 2026-2027 Ruud de Ridder.
 * SPDX-License-Identifier: GPL-2.0-or-later
 *
 * This program is free software; you may redistribute it and/or modify
 * it under the terms of the GNU General Public License, version 2 or later.
 * This program is distributed without any warranty.
 * See the LICENSE file for details.
 */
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
