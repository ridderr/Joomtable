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
use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomtable\Component\Joomtable\Administrator\Extension\JoomtableComponent;
return new class implements ServiceProviderInterface {
 public function register(Container $container) {
  $container->registerServiceProvider(new MVCFactory('Joomtable\\Component\\Joomtable'));
  $container->registerServiceProvider(new ComponentDispatcherFactory('Joomtable\\Component\\Joomtable'));
  $container->set(ComponentInterface::class, function(Container $c) {
   $component = new JoomtableComponent($c->get(ComponentDispatcherFactoryInterface::class));
   $component->setMVCFactory($c->get(MVCFactoryInterface::class)); return $component;
  });
 }
};
