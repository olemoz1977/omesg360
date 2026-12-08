(()=>{'use strict';
const form=document.getElementById('editor');if(!form)return;
const kind=form.elements.kind,status=form.elements.status,maturity=form.elements.maturity,approve=form.elements.approve;
let lastCase=status.value==='resource'?'observed':status.value;
function sync(){const isCase=kind.value==='case';if(isCase){if(status.value==='resource')status.value=lastCase;maturity.value='';}else{if(status.value!=='resource')lastCase=status.value;status.value='resource';}
form.querySelector('[data-case-status]').hidden=!isCase;form.querySelector('[data-maturity]').hidden=isCase;
for(const el of form.querySelectorAll('[data-detail-field]')){const field=el.querySelector('textarea');el.hidden=!isCase&&!field.value.trim();}
const lt=form.querySelector('[data-language=lt]');lt.hidden=Array.from(lt.querySelectorAll('[data-detail-field]')).every(el=>el.hidden);
}
let dirty=false;form.addEventListener('input',()=>{dirty=true;});for(const f of document.querySelectorAll('.attachments form,.account form'))f.addEventListener('submit',e=>{if(dirty&&!confirm('Neišsaugoti teksto pakeitimai bus prarasti. Tęsti?'))e.preventDefault();});
kind.addEventListener('change',sync);status.addEventListener('change',()=>{lastCase=status.value;});sync();
const publish=form.querySelector('button[value=publish]'),dialog=document.getElementById('publish-dialog');
if(dialog&&typeof dialog.showModal==='function'){
document.getElementById('approval-fallback').hidden=true;
let allowed=false;
form.addEventListener('submit',e=>{if(e.submitter!==publish)return;if(allowed){allowed=false;return;}e.preventDefault();approve.checked=false;dialog.showModal();});
document.getElementById('cancel-publish').addEventListener('click',()=>dialog.close());
document.getElementById('confirm-publish').addEventListener('click',()=>{approve.checked=true;dialog.close();allowed=true;form.requestSubmit(publish);allowed=false;});
}
const preview=document.getElementById('preview-dialog'),source=document.getElementById('preview-source');
if(preview&&source&&typeof preview.showModal==='function'){preview.append(source);document.getElementById('close-preview').addEventListener('click',()=>preview.close());preview.showModal();}
})();