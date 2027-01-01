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
namespace Joomtable\Component\Joomtable\Administrator\Helper;
\defined('_JEXEC') or die;
final class SafeQuery {
 public static function prepare(string $sql): string {
  $sql=trim($sql);
  if (str_ends_with($sql,';')) $sql=rtrim(substr($sql,0,-1));
  if (!preg_match('/^SELECT\b/i',$sql) || strlen($sql)>12000) throw new \InvalidArgumentException('Alleen een SELECT-query is toegestaan.');
  $quote=null; $len=strlen($sql);
  for($i=0;$i<$len;$i++) {
   $ch=$sql[$i];
   if ($quote!==null) {
    if ($ch==='\\' && $i+1<$len) {$i++;continue;}
    if ($ch===$quote) {if ($i+1<$len && $sql[$i+1]===$quote) {$i++;continue;} $quote=null;}
   } elseif ($ch==="'" || $ch==='"' || $ch==='`') $quote=$ch;
   elseif ($ch===';') throw new \InvalidArgumentException('Meerdere SQL-statements zijn niet toegestaan.');
  }
  if ($quote!==null) throw new \InvalidArgumentException('Niet-afgesloten SQL-string.');
  return $sql;
 }
}
