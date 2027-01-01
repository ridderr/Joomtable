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
namespace Joomtable\Component\Joomtable\Site\Controller;
\defined('_JEXEC') or die;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
class ExportController extends BaseController {
 public function download(): void {
  $app=Factory::getApplication();$alias=$app->getInput()->getCmd('alias');
  if (!preg_match('/^[a-z0-9_-]{1,100}$/D',$alias)) throw new \RuntimeException('Ongeldige alias',400);
  $db=Factory::getContainer()->get(DatabaseInterface::class);
  $q=$db->getQuery(true)->select('*')->from($db->quoteName('#__joomtable_tables'))->where('alias = :alias')->where('published = 1')->bind(':alias',$alias);
  $db->setQuery($q);$t=$db->loadObject();$user=$app->getIdentity();
  if (!$t || !(int)$t->csv_enabled || !$user->authorise('core.admin')) throw new \RuntimeException('Geen toegang',403);
  // Do not execute arbitrary SQL until the policy has been validated.
  $sql=\Joomtable\Component\Joomtable\Administrator\Helper\SafeQuery::prepare((string)$t->sql_text);
  try { $db->setQuery($sql,0,500);$rows=$db->loadAssocList(); } catch (\Throwable $e) { throw new \RuntimeException('CSV-export mislukt. Controleer de opgeslagen query.',500); }
  $cols=$rows?array_keys($rows[0]):[];
  $heads=preg_split('/\r\n|\r|\n/',trim((string)$t->headings));
  $labels=array_map(fn($i)=>trim($heads[$i]??'')!==''?$heads[$i]:$cols[$i],array_keys($cols));
  $types=preg_split('/\r\n|\r|\n/',trim((string)($t->column_types??'')));
  $format=$app->getInput()->getCmd('format','csv');
  if ($format==='xlsx') { $this->xlsx($alias,$cols,$labels,$types,$rows); return; }
  while(ob_get_level()) ob_end_clean();
  header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="joomtable-'.$alias.'.csv"');header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store');
  $out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
  if ($rows) { fputcsv($out,$labels,';', '"', '');foreach($rows as $row) { $safe=[];foreach($cols as $col){$v=(string)($row[$col]??'');if(preg_match('/^[\s]*[=+@-]/u',$v))$v="'".$v;$safe[]=$v;}fputcsv($out,$safe,';', '"', '');} }
  fclose($out);$app->close();
 }
 private function xlsx(string $alias,array $cols,array $labels,array $types,array $rows): void {
  if (!class_exists('ZipArchive')) throw new \RuntimeException('PHP ZipArchive is vereist voor XLSX-export.',500);
  $esc=fn($s)=>htmlspecialchars((string)$s,ENT_XML1|ENT_QUOTES,'UTF-8');
  $cell=function($value,$type) use($esc) {
   $value=(string)($value??'');
   if ($type==='number' && is_numeric($value) && !preg_match('/^0\d/',$value)) return '<c><v>'.$esc($value).'</v></c>';
   return '<c t="inlineStr"><is><t xml:space="preserve">'.$esc($value).'</t></is></c>';
  };
  $xml='<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
  $xml.='<row>';foreach($labels as $h)$xml.=$cell($h,'text');$xml.='</row>';
  foreach($rows as $row){$xml.='<row>';foreach($cols as $i=>$col)$xml.=$cell($row[$col]??'',trim($types[$i]??'auto'));$xml.='</row>';}
  $xml.='</sheetData></worksheet>';
  $tmp=tempnam(sys_get_temp_dir(),'jt');$zip=new \ZipArchive();if($zip->open($tmp,\ZipArchive::CREATE|\ZipArchive::OVERWRITE)!==true)throw new \RuntimeException('Kan XLSX niet maken',500);
  $zip->addFromString('[Content_Types].xml','<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
  $zip->addFromString('_rels/.rels','<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
  $zip->addFromString('xl/workbook.xml','<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Joomtable" sheetId="1" r:id="rId1"/></sheets></workbook>');
  $zip->addFromString('xl/_rels/workbook.xml.rels','<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
  $zip->addFromString('xl/worksheets/sheet1.xml',$xml);$zip->close();
  while(ob_get_level())ob_end_clean();header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');header('Content-Disposition: attachment; filename="joomtable-'.$alias.'.xlsx"');header('Cache-Control: no-store');readfile($tmp);unlink($tmp);Factory::getApplication()->close();
 }

}
