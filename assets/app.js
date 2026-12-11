const t=document.querySelector('.toggle'),n=document.querySelector('nav');
if(t&&n){const set=o=>{t.setAttribute('aria-expanded',String(o));n.classList.toggle('open',o)};
t.addEventListener('click',()=>set(t.getAttribute('aria-expanded')!=='true'));
n.addEventListener('click',e=>{if(e.target.closest('a'))set(false)});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&n.classList.contains('open')){set(false);t.focus()}});}
// Count WhatsApp, call and form enquiries when Google Analytics 4 is switched on (GA4_ID in index.php).
document.addEventListener('click',e=>{const a=e.target.closest('a[href^="https://wa.me"],a[href^="tel:"]');if(a&&window.gtag)gtag('event',a.href.startsWith('tel:')?'click_call':'click_whatsapp',{page_path:location.pathname})});
document.addEventListener('submit',e=>{if(e.target.id==='enquiry'&&window.gtag)gtag('event','generate_lead',{page_path:location.pathname})});
// Keep what the visitor typed if the server sends the form back with an error (tab-only storage, never in the URL).
(()=>{const f=document.getElementById('enquiry');if(!f)return;const k='nd-enquiry',names=['name','phone','need','budget','message'];
let st=null;try{st=window.sessionStorage}catch(e){}
f.addEventListener('submit',()=>{if(!st)return;const d={};names.forEach(n=>{if(f.elements[n])d[n]=f.elements[n].value});try{st.setItem(k,JSON.stringify(d))}catch(e){}});
const err=f.querySelector('.form-error');
if(err&&st){try{const d=JSON.parse(st.getItem(k)||'{}');names.forEach(n=>{if(f.elements[n]&&d[n])f.elements[n].value=d[n]})}catch(e){}if(/details/.test(location.search)&&f.elements.phone)f.elements.phone.setAttribute('aria-invalid','true');err.focus()}
else if(st&&location.pathname==='/thank-you'){try{st.removeItem(k)}catch(e){}}})();
// Close the mobile menu when keyboard focus leaves it.
if(n&&t)n.addEventListener('focusout',e=>{if(n.classList.contains('open')&&!n.contains(e.relatedTarget)&&e.relatedTarget!==t){t.setAttribute('aria-expanded','false');n.classList.remove('open')}});
document.addEventListener('click',e=>{const b=e.target.closest('a.button,a.under');if(b&&window.gtag&&!/^(https:\/\/wa\.me|tel:)/.test(b.getAttribute('href')||''))gtag('event','cta_click',{link_text:b.textContent.trim().slice(0,60),page_path:location.pathname})});
