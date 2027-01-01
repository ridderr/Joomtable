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
namespace Joomtable\Plugin\Content\Joomtable\Extension;
\defined('_JEXEC') or die;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Event\SubscriberInterface;
final class Joomtable extends CMSPlugin implements SubscriberInterface {
 public static function getSubscribedEvents(): array { return ['onContentPrepare'=>'prepare']; }
 private function escape($x): string { return htmlspecialchars((string)$x,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
 public function prepare(ContentPrepareEvent $event): void {
  $app=$this->getApplication(); if (!$app->isClient('site')) return;
  $item=$event->getItem(); if (!isset($item->text) || !is_string($item->text) || stripos($item->text,'{joomtable')===false) return;
  $item->text=preg_replace_callback('/\{joomtable\s+([a-z0-9_-]{1,100})\}/i',fn($m)=>$this->render(strtolower($m[1])),$item->text);
 }
 private function render(string $alias): string {
  $app=$this->getApplication(); $user=$app->getIdentity();
  try {
   $db=Factory::getContainer()->get(DatabaseInterface::class);
   $q=$db->getQuery(true)->select('*')->from($db->quoteName('#__joomtable_tables'))->where($db->quoteName('alias').' = :alias')->where($db->quoteName('published').' = 1')->bind(':alias',$alias);
   $db->setQuery($q); $config=$db->loadObject(); if (!$config) return '';

   $sql=(string)$config->sql_text;
   // Fail closed on every request; SQL text is loaded only from administrator-maintained storage.
   $sql=\Joomtable\Component\Joomtable\Administrator\Helper\SafeQuery::prepare($sql);
   $db->setQuery($sql,0,500); $rows=$db->loadAssocList();
   if (!$rows) return '<div class="joomtable-empty">Geen resultaten</div>';
   $columns=array_keys($rows[0]); $heads=preg_split('/\r\n|\r|\n/',trim((string)$config->headings));
   $id='jt-'.bin2hex(random_bytes(6));
   $html='<div class="joomtable-wrap"><table class="joomtable" id="'.$id.'"><thead><tr>';
   foreach ($columns as $i=>$col) $html.='<th scope="col"><button type="button" class="joomtable-sort" data-type="'.$this->escape(trim(preg_split('/\r\n|\r|\n/',trim((string)($config->column_types??'')))[$i]??'auto')).'">'.$this->escape($heads[$i]??$col).' <span aria-hidden="true">↕</span></button></th>';
   $html.='</tr></thead><tbody>';
   foreach ($rows as $row) { $html.='<tr>'; foreach ($columns as $col) $html.='<td>'.$this->escape($row[$col]??'').'</td>'; $html.='</tr>'; }
   $html.='</tbody></table>';
   if ((int)$config->csv_enabled && $user->authorise('core.admin')) {
    $url='index.php?option=com_joomtable&task=export.download&alias='.rawurlencode($alias);
    $html.='<p><a rel="nofollow" href="'.$this->escape(\Joomla\CMS\Router\Route::_($url)).'">CSV downloaden</a> &nbsp; <a rel="nofollow" href="'.$this->escape(\Joomla\CMS\Router\Route::_($url.'&format=xlsx')).'">Excel downloaden</a></p>';
   }
   $html.='</div>';
   $doc=$app->getDocument();$defaultCss=(string)file_get_contents(__DIR__.'/../../media/joomtable.css');
   $custom='';
   try { $db->setQuery('SELECT custom_css FROM ' . $db->quoteName('#__joomtable_settings') . ' WHERE id=1'); $custom=(string)($db->loadResult() ?: ''); } catch (\Throwable $ignored) {}
   $css=str_starts_with($custom,'/* Joomtable full stylesheet */') ? $custom : $defaultCss."\n".$custom;
   $doc->addStyleDeclaration($css);
   $doc->addScriptDeclaration(file_get_contents(__DIR__.'/../../media/joomtable.js'));
   return $html;
  } catch (\Throwable $e) { return '<div class="alert alert-warning">Joomtable kan deze tabel niet weergeven.</div>'; }
 }

}
