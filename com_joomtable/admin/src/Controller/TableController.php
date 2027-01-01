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
namespace Joomtable\Component\Joomtable\Administrator\Controller;
\defined('_JEXEC') or die;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Session\Session;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
class TableController extends BaseController {
 private function guard(): void { if (!Factory::getApplication()->getIdentity()->authorise('core.admin') || !Session::checkToken('post')) throw new \RuntimeException('Access denied or invalid token',403); }
 public function save(): void {
  $this->guard(); $app=Factory::getApplication(); $in=$app->getInput(); $db=Factory::getContainer()->get(DatabaseInterface::class);
  $id=$in->post->getInt('id'); $title=trim($in->post->getString('title')); $alias=strtolower(trim($in->post->getString('alias')));
  $sql=trim($in->post->get('sql_text','','raw')); $headings=trim($in->post->get('headings','','raw'));
  $combined=trim($in->post->get('columns_combined','','raw'));
  $names=[];$chosen=[];
  if ($combined!=='') foreach(preg_split('/\r\n|\r|\n/',$combined) as $line) {
   $parts=explode(';',$line,2); $name=trim($parts[0]); $kind=strtolower(trim($parts[1]??'auto'));
   if ($kind==='') $kind='auto';
   if (!in_array($kind,['auto','text','number','date'],true)) throw new \RuntimeException('Invalid column type: '.$kind,400);
   $names[]=$name; $chosen[]=$kind;
  }
  $headings=implode("\n",$names);
  $types=implode("\n",$chosen);
  // Combined column settings replace the legacy separate fields.

  $typesArray=array_map('trim',preg_split('/\r\n|\r|\n/',$types));
  foreach($typesArray as $type) if ($type!=='' && !in_array($type,['auto','text','number','date'],true)) throw new \RuntimeException('Invalid column type',400);
  $published=$in->post->getInt('published') ? 1:0; $access=1; // Article permissions govern HTML visibility; column retained for schema compatibility.
  $csv=$in->post->getInt('csv_enabled')?1:0; $super=1; // CSV is always restricted to Super Users.
  if (!$title || !preg_match('/^[a-z0-9_-]{1,100}$/D',$alias)) throw new \RuntimeException('Invalid title or alias',400);
  // SQL is only stored here; execution happens only on the frontend.
  if (strlen($sql)>12000 || strlen($headings)>5000) throw new \RuntimeException('Input too long',400);
  $obj=(object)['title'=>$title,'alias'=>$alias,'sql_text'=>$sql,'headings'=>$headings,'column_types'=>$types,'published'=>$published,'access'=>$access,'csv_enabled'=>$csv,'csv_superuser'=>$super];
  if (!$id) { $lookup=$db->getQuery(true)->select('id')->from($db->quoteName('#__joomtable_tables'))->where('alias = :alias')->bind(':alias',$alias); $db->setQuery($lookup); $id=(int)$db->loadResult(); }
  if ($id) { $obj->id=$id; $q=$db->getQuery(true)->select('id')->from($db->quoteName('#__joomtable_tables'))->where('id = :id')->bind(':id',$id,ParameterType::INTEGER); $db->setQuery($q); if (!$db->loadResult()) throw new \RuntimeException('Record not found',404); $db->updateObject('#__joomtable_tables',$obj,'id'); }
  else $db->insertObject('#__joomtable_tables',$obj);
  $this->setRedirect('index.php?option=com_joomtable&id=' . ($id ?: (int)$obj->id),'Table saved.');
 }
 public function savecss(): void {
  $this->guard(); $app=Factory::getApplication(); $db=Factory::getContainer()->get(DatabaseInterface::class);
  $css=$app->getInput()->post->get('custom_css','','raw');
  if (strlen($css)>50000 || preg_match('~</?style|@import|url\s*\(|expression\s*\(~i',$css)) throw new \RuntimeException('CSS contains unsupported input',400);
  $css='/* Joomtable full stylesheet */' . "\n" . $css;
  $settings=(object)['id'=>1,'custom_css'=>$css];
  $db->setQuery('SELECT id FROM '.$db->quoteName('#__joomtable_settings').' WHERE id=1');
  if ($db->loadResult()) $db->updateObject('#__joomtable_settings',$settings,'id');
  else $db->insertObject('#__joomtable_settings',$settings);
  $this->setRedirect('index.php?option=com_joomtable','CSS saved');
 }
 public function delete(): void {
  $this->guard(); $id=Factory::getApplication()->getInput()->post->getInt('id');
  $db=Factory::getContainer()->get(DatabaseInterface::class);
  $q=$db->getQuery(true)->delete($db->quoteName('#__joomtable_tables'))->where('id = :id')->bind(':id',$id,ParameterType::INTEGER);$db->setQuery($q)->execute();
  $this->setRedirect('index.php?option=com_joomtable','Table deleted');
 }
}
