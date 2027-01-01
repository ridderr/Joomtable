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
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
$r=$this->record; $e=fn($x)=>htmlspecialchars((string)$x,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
?>

<div class="container-fluid" style="max-width:1180px">
<h1>Joomtable 1.0.11</h1>
<h2>
<?= $r?'Edit table':'New table' ?>

</h2>
<form id="jt-editor-form" class="card card-body mb-4" method="post" action="<?= Route::_('index.php?option=com_joomtable&task=table.save') ?>
">
<input type="hidden" name="id" value="<?= (int)($r->id??0) ?>
">
<div class="mb-3">
<label class="form-label" style="display:block;width:100%;max-width:520px">Title <input class="form-control" style="width:100%;max-width:520px" required maxlength="190" name="title" value="<?= $e($r->title??'') ?>
">
</label>
</div>
<div class="mb-3">
<label class="form-label" style="display:block;width:100%;max-width:520px">Alias <input class="form-control" style="width:100%;max-width:520px" required pattern="[a-z0-9_-]+" maxlength="100" name="alias" value="<?= $e($r->alias??'') ?>
">
</label>
</div>
<div class="mb-3">
<label class="form-label">SQL query <small class="text-muted">Only Super Users can edit this query. Visitors cannot submit SQL.</small>
<textarea class="form-control font-monospace" style="width:100%;min-height:340px;resize:both;min-width:300px" rows="12" required id="jt-sql" name="sql_text">
<?= $e($r->sql_text??'SELECT id, title FROM #__content WHERE state = 1 ORDER BY id DESC') ?>

</textarea>
</label>
<div class="mt-2">
<button class="btn btn-outline-secondary" type="button" id="jt-format">Format SQL</button> <small id="jt-format-msg" class="text-muted">
</small>
</div>
</div>

<?php
$heads=preg_split('/\r\n|\r|\n/',trim((string)($r->headings??'')));
$types=preg_split('/\r\n|\r|\n/',trim((string)($r->column_types??'')));
$combined=[];
foreach ($heads as $i=>$head) {
 if ($head==='' && count($heads)===1) continue;
 $type=trim($types[$i]??'auto');
 $combined[]=$head.($type!=='' && $type!=='auto'?';'.$type:'');
}
?>

<div class="mb-3">
<label class="form-label" style="display:block" for="jt-columns">Column settings (heading;type)</label>
<textarea id="jt-columns" class="form-control font-monospace" style="width:100%;resize:both;min-width:300px;min-height:120px" rows="5" name="columns_combined" placeholder="Lidnummer;text&#10;Naam&#10;Groep">
<?= $e(implode("\n",$combined)) ?>

</textarea>
<small>One column per line. Optional type: auto, text, number, or date. Default: auto.</small>
</div>


<?php foreach (['published'=>'Published','csv_enabled'=>'Enable downloads (Super Users only)'] as $key=>$label): ?>

<div class="mb-2">
<label>
<input type="checkbox" name="<?= $key ?>
" value="1" <?= (int)($r->$key??($key==='csv_superuser'?1:0))?'checked':'' ?>
> <?= $label ?>

</label>
</div>

<?php endforeach; ?>

<?= HTMLHelper::_('form.token') ?>

<button class="btn btn-primary" type="submit">Save</button>
<a class="btn btn-outline-primary ms-2" id="jt-new" href="<?= Route::_('index.php?option=com_joomtable') ?>">New</a>
</form>
<hr>
<h2>Tables</h2>
<table class="table table-striped" id="jt-admin-table">
<thead>
<tr>
<th><button type="button" class="btn btn-link p-0 text-body text-decoration-none jt-admin-sort" data-column="0" aria-label="Sort by Title">Title <span class="jt-sort-indicator" aria-hidden="true"></span></button></th>
<th><button type="button" class="btn btn-link p-0 text-body text-decoration-none jt-admin-sort" data-column="1" aria-label="Sort by Alias">Alias <span class="jt-sort-indicator" aria-hidden="true"></span></button></th>
<th><button type="button" class="btn btn-link p-0 text-body text-decoration-none jt-admin-sort" data-column="2" aria-label="Sort by Status">Status <span class="jt-sort-indicator" aria-hidden="true"></span></button></th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php foreach ($this->items as $item): ?>

<tr>
<td>
<a href="<?= Route::_('index.php?option=com_joomtable&id='.(int)$item->id) ?>
">
<?= $e($item->title) ?>

</a>
</td>
<td>
<code>{joomtable <?= $e($item->alias) ?>
}</code> <button type="button" class="btn btn-sm btn-outline-secondary jt-copy" data-shortcode="<?= $e('{joomtable '.$item->alias.'}') ?>" aria-label="Copy shortcode for <?= $e($item->title) ?>">Copy</button>
</td>
<td>
<?= $item->published?'Published':'Unpublished' ?>

</td>
<td>
<form method="post" action="<?= Route::_('index.php?option=com_joomtable&task=table.delete') ?>
" onsubmit="return confirm('Delete this table?')">
<input type="hidden" name="id" value="<?= (int)$item->id ?>
">
<?= HTMLHelper::_('form.token') ?>

<button class="btn btn-danger" type="submit">Delete</button>
</form>
</td>
</tr>

<?php endforeach; ?>

</tbody>
</table>
<hr>
<h2>Table CSS</h2>
<p>Edit the complete active stylesheet. Restore Default loads the original CSS into the editor; click Save CSS to apply it.</p>
<form method="post" action="<?= Route::_('index.php?option=com_joomtable&task=table.savecss') ?>
">
<textarea class="form-control font-monospace" id="jt-css" name="custom_css" rows="18" style="width:100%;resize:both" >
<?= $e($this->effectiveCss) ?>

</textarea>
<?= HTMLHelper::_('form.token') ?>

<button class="btn btn-primary mt-2" type="submit">Save CSS</button> <button class="btn btn-outline-secondary mt-2" type="button" id="jt-reset-css">Restore Default</button>
</form>
</div>

<script>
(()=>{const title=document.querySelector('[name="title"]'),alias=document.querySelector('[name="alias"]');if(!title||!alias)return;
let manual=!!alias.value;alias.addEventListener('input',()=>manual=true);
title.addEventListener('input',()=>{if(manual)return;alias.value=title.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'').slice(0,100);});})();
</script>

<script>
(()=>{
 const button=document.getElementById('jt-format'),input=document.getElementById('jt-sql'),message=document.getElementById('jt-format-msg');
 if(!button||!input)return;
 button.addEventListener('click',()=>{
  const sql=input.value;
  // Conservative formatter: refuse comments and preserve every quoted segment exactly.
  if(/--[^\r\n]*|\/\*|\*\//.test(sql) || /(^|\n)\s*#(?!__)/.test(sql)){message.textContent='Comments detected; formatting skipped.';return;}
  let segments=[],start=0,quote=null;
  for(let i=0;i<sql.length;i++){
   const c=sql[i];
   if(quote){if(c==='\\'){i++;continue;}if(c===quote){if(sql[i+1]===quote){i++;continue;}segments.push([true,sql.slice(start,i+1)]);start=i+1;quote=null;}}
   else if(c==="'"||c==='"'||c==='`'){if(i>start)segments.push([false,sql.slice(start,i)]);start=i;quote=c;}
  }
  if(quote){message.textContent='Unclosed quote; formatting skipped.';return;}
  if(start<sql.length)segments.push([false,sql.slice(start)]);
  const keywords=/\b(ORDER\s+BY|GROUP\s+BY|UNION\s+ALL|LEFT\s+JOIN|RIGHT\s+JOIN|INNER\s+JOIN|SELECT|FROM|WHERE|HAVING|LIMIT|JOIN|UNION|AND|OR)\b/gi;
  let output=segments.map(([quoted,text])=>quoted?text:text.replace(/\s+/g,' ').replace(keywords,(match)=>'\n'+match.toUpperCase())).join('');
  output=output.replace(/^\s*\n/,'').replace(/\n[ \t]*/g,'\n').trim();
  input.value=output;message.textContent='Preview formatted. Save to keep changes.';
 });
})();
</script>

<script>
(()=>{const button=document.getElementById('jt-reset-css'),editor=document.getElementById('jt-css');if(!button||!editor)return;
const defaults=<?= json_encode($this->defaultCss, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>
;
button.addEventListener('click',()=>{if(confirm('Replace editor contents with the default stylesheet? Save CSS to apply.'))editor.value=defaults;});})();
</script>

<script>
(() => {
 const table = document.getElementById('jt-admin-table');
 if (table) {
  const body = table.tBodies[0];
  const buttons = [...table.querySelectorAll('.jt-admin-sort')];
  let column = 0, ascending = true;
  const render = () => {
   const rows = [...body.rows];
   rows.sort((a,b) => {
    const x = a.cells[column].querySelector('code')?.textContent.trim() || a.cells[column].textContent.trim();
    const y = b.cells[column].querySelector('code')?.textContent.trim() || b.cells[column].textContent.trim();
    return x.localeCompare(y, undefined, {numeric:true, sensitivity:'base'}) * (ascending ? 1 : -1);
   });
   rows.forEach(row => body.appendChild(row));
   buttons.forEach(button => {
    const active = Number(button.dataset.column) === column;
    button.querySelector('.jt-sort-indicator').textContent = active ? (ascending ? '▲' : '▼') : '';
    button.closest('th').setAttribute('aria-sort', active ? (ascending ? 'ascending' : 'descending') : 'none');
   });
  };
  buttons.forEach(button => button.addEventListener('click', () => {
   const next = Number(button.dataset.column);
   ascending = next === column ? !ascending : true;
   column = next;
   render();
  }));
  render();
 }
 const editor = document.getElementById('jt-editor-form');
 const newButton = document.getElementById('jt-new');
 if (editor && newButton) {
  const initial = new FormData(editor);
  const snapshot = () => [...new FormData(editor).entries()].filter(([key]) => key !== 'task').map(([key,value]) => [key,String(value)]);
  const original = JSON.stringify(snapshot());
  newButton.addEventListener('click', event => {
   if (JSON.stringify(snapshot()) !== original && !confirm('Discard unsaved changes and create a new table?')) event.preventDefault();
  });
 }
 const feedback = document.createElement('span');
 feedback.className = 'visually-hidden';
 feedback.setAttribute('role','status');
 feedback.setAttribute('aria-live','polite');
 table?.parentNode.insertBefore(feedback, table.nextSibling);
 document.querySelectorAll('.jt-copy').forEach(button => button.addEventListener('click', async () => {
  const value = button.dataset.shortcode;
  const original = button.textContent;
  try {
   if (navigator.clipboard && window.isSecureContext) await navigator.clipboard.writeText(value);
   else {
    const input = document.createElement('textarea');
    input.value = value; input.style.position='absolute'; input.style.left='-9999px';
    document.body.appendChild(input); input.select();
    const ok = document.execCommand('copy'); input.remove();
    if (!ok) throw new Error('Copy unavailable');
   }
   button.textContent = 'Copied!'; feedback.textContent = 'Shortcode copied';
  } catch (error) { button.textContent = 'Copy failed'; feedback.textContent = 'Copy failed'; }
  setTimeout(() => { button.textContent = original; }, 1800);
 }));
})();
</script>
