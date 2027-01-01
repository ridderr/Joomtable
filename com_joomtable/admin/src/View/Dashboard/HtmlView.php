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
namespace Joomtable\Component\Joomtable\Administrator\View\Dashboard;
\defined('_JEXEC') or die;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
class HtmlView extends BaseHtmlView {
 public string $customCss = ''; public string $defaultCss = ''; public string $effectiveCss = ''; public array $items = []; public ?object $record = null;
 public function display($tpl = null) {
  $app=Factory::getApplication(); if (!$app->getIdentity()->authorise('core.admin')) throw new \RuntimeException('Geen toegang',403);
  $db=Factory::getContainer()->get(DatabaseInterface::class);
  $q=$db->getQuery(true)->select('*')->from($db->quoteName('#__joomtable_tables'))->order('title ASC')->order('id ASC');
  $db->setQuery($q); $this->items=$db->loadObjectList();
  $id=$app->getInput()->getInt('id'); if ($id) { $q=$db->getQuery(true)->select('*')->from($db->quoteName('#__joomtable_tables'))->where('id = :id')->bind(':id',$id,\Joomla\Database\ParameterType::INTEGER); $db->setQuery($q); $this->record=$db->loadObject(); }
  $db->setQuery('SELECT custom_css FROM ' . $db->quoteName('#__joomtable_settings') . ' WHERE id=1');
    $this->customCss=(string)($db->loadResult() ?: '');
    $file=JPATH_PLUGINS . '/content/joomtable/media/joomtable.css';
    $this->defaultCss=is_readable($file)?(string)file_get_contents($file):'';
    $this->effectiveCss=str_starts_with($this->customCss,'/* Joomtable full stylesheet */')
       ? $this->customCss : $this->defaultCss . ($this->customCss!==''?"\n\n/* Previous custom CSS */\n".$this->customCss:'');
    parent::display($tpl);
 }
}
