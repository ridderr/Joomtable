
<?php
\defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
$r=$this->record; $e=fn($x)=>htmlspecialchars((string)$x,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
?>

<div class="container-fluid" style="max-width:1180px">
<h1>Joomtable 1.0.10</h1>
<h2>
<?= $r?'Edit table':'New table' ?>

</h2>
<form class="card card-body mb-4" method="post" action="<?= Route::_('index.php?option=com_joomtable&task=table.save') ?>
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
</form>
<hr>
<h2>Tables</h2>
<table class="table table-striped">
<thead>
<tr>
<th>Title</th>
<th>Alias</th>
<th>Status</th>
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
}</code>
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
