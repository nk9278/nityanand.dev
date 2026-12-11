const t=document.querySelector('.toggle'),n=document.querySelector('nav');
if(t&&n){const set=o=>{t.setAttribute('aria-expanded',String(o));n.classList.toggle('open',o)};
t.addEventListener('click',()=>set(t.getAttribute('aria-expanded')!=='true'));
n.addEventListener('click',e=>{if(e.target.closest('a'))set(false)});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&n.classList.contains('open')){set(false);t.focus()}});}
