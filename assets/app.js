const t=document.querySelector('.toggle'),n=document.querySelector('nav');
if(t&&n){const set=o=>{t.setAttribute('aria-expanded',String(o));n.classList.toggle('open',o)};
t.addEventListener('click',()=>set(t.getAttribute('aria-expanded')!=='true'));
n.addEventListener('click',e=>{if(e.target.closest('a'))set(false)});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&n.classList.contains('open')){set(false);t.focus()}});}
// Count WhatsApp, call and form enquiries when Google Analytics 4 is switched on (GA4_ID in index.php).
document.addEventListener('click',e=>{const a=e.target.closest('a[href^="https://wa.me"],a[href^="tel:"]');if(a&&window.gtag)gtag('event',a.href.startsWith('tel:')?'click_call':'click_whatsapp',{page_path:location.pathname})});
document.addEventListener('submit',e=>{if(e.target.id==='enquiry'&&window.gtag)gtag('event','generate_lead',{page_path:location.pathname})});
