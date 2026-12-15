// هوية متجر الأحذية: 3D tilt, parallax, reveal, بحث فوري, درج سلة, مقاسات
(function(){
const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
// قائمة جانبية للهاتف
const md=$('#menuDrawer'),mo=$('#menuOverlay');
function menu(o){if(md)md.classList.toggle('open',o);if(mo)mo.classList.toggle('show',o);document.body.style.overflow=o?'hidden':''}
const sb=$('#searchBtn'),sbar=$('#searchBar');
if(sb)sb.onclick=()=>{sbar.classList.toggle('open');if(sbar.classList.contains('open'))setTimeout(()=>$('#searchInput')?.focus(),150)};
const mb=$('#menuBtn');if(mb)mb.onclick=()=>menu(true);
const mc=$('#menuClose');if(mc)mc.onclick=()=>menu(false);
if(mo)mo.onclick=()=>menu(false);
// reveal
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting)e.target.classList.add('in')}),{threshold:.12});
$$('.reveal').forEach(el=>io.observe(el));
// 3D tilt للهيرو والبطاقات
function tilt(el,max){ if(!el)return; el.addEventListener('mousemove',ev=>{const r=el.getBoundingClientRect(),x=(ev.clientX-r.left)/r.width-.5,y=(ev.clientY-r.top)/r.height-.5;el.style.transform=`rotateY(${x*max}deg) rotateX(${-y*max}deg)`}); el.addEventListener('mouseleave',()=>el.style.transform=''); }
tilt($('#shoeCard'),16); $$('.p-card').forEach(c=>tilt(c,6));
// parallax عند التمرير
const stage=$('#shoeCard'); if(stage)addEventListener('scroll',()=>{const y=scrollY; if(y<900)stage.style.translate=`0 ${y*.12}px`},{passive:true});
// ألوان الإضاءة
$$('.colorway').forEach(b=>b.onclick=()=>{document.documentElement.style.setProperty('--glow',b.dataset.glow);$$('.colorway').forEach(x=>x.classList.remove('active'));b.classList.add('active')});
// بحث فوري
const si=$('#searchInput'),sr=$('#searchResults');
if(si){let t;si.addEventListener('input',()=>{clearTimeout(t);const q=si.value.trim();if(q.length<2){sr.style.display='none';return}
 t=setTimeout(async()=>{const r=await fetch(si.dataset.api+'?q='+encodeURIComponent(q));const d=await r.json();
  sr.innerHTML=d.length?d.map(p=>`<a href="${p.url}"><img src="${p.img}"><span>${p.name}<br><b>${p.price}</b></span></a>`).join(''):'<div class="p-3">لا نتائج</div>';
  sr.style.display='block'},220)});
 document.addEventListener('click',e=>{if(!sr.contains(e.target)&&e.target!==si)sr.style.display='none'});}
// درج السلة
const drawer=$('#cartDrawer'),ov=$('#drawerOverlay');
function openCart(){drawer&&drawer.classList.add('open');ov&&ov.classList.add('show')}
function closeCart(){drawer&&drawer.classList.remove('open');ov&&ov.classList.remove('show')}
$$('[data-open-cart]').forEach(b=>b.onclick=e=>{e.preventDefault();openCart()});
$$('[data-close-cart]').forEach(b=>b.onclick=closeCart); if(ov)ov.onclick=closeCart;
// إضافة سريعة / مفضلة عبر AJAX
document.addEventListener('submit',async e=>{
 const f=e.target.closest('form[data-ajax]'); if(!f)return; e.preventDefault();
 const r=await fetch(f.action,{method:'POST',body:new FormData(f)}); const d=await r.json().catch(()=>({}));
 if(d.cart_count!==undefined)$$('.cart-count').forEach(x=>x.textContent=d.cart_count);
 if(d.wish_count!==undefined)$$('.wish-count').forEach(x=>x.textContent=d.wish_count);
 if(d.drawer_html&&$('#drawerBody')){$('#drawerBody').innerHTML=d.drawer_html;openCart()}
 if(d.msg)alert(d.msg); if(d.reload)location.reload();
});
// اختيار مقاس/لون في صفحة المنتج والمودال
$$('[data-variant-picker]').forEach(box=>{
 const vid=box.querySelector('[name=variant_id]'),stockEl=box.querySelector('.variant-stock'),priceEl=box.querySelector('.variant-price');
 let size=null,color=null; const data=JSON.parse(box.dataset.variants||'[]');
 function upd(){const v=data.find(v=>(!size||v.size==size)&&(!color||v.color==color));
   if(v){vid.value=v.id; if(stockEl)stockEl.textContent=v.stock>0?('متوفر ('+v.stock+')'):'نافد حالياً'; if(priceEl&&v.price>0)priceEl.textContent=v.price+' '+box.dataset.currency;
     const wa=box.querySelector('.wa-order'); if(wa)wa.href=wa.dataset.base+encodeURIComponent(' مقاس '+v.size+' لون '+v.color);}}
 box.querySelectorAll('.size-btn').forEach(b=>b.onclick=()=>{box.querySelectorAll('.size-btn').forEach(x=>x.classList.remove('active'));b.classList.add('active');size=b.dataset.size;upd()});
 box.querySelectorAll('.color-btn').forEach(b=>b.onclick=()=>{box.querySelectorAll('.color-btn').forEach(x=>x.classList.remove('active'));b.classList.add('active');color=b.dataset.color;upd()});
 const first=box.querySelector('.size-btn:not(:disabled)'); if(first)first.click();
 const fc=box.querySelector('.color-btn'); if(fc)fc.click();
});
// تدوير 360 بالسحب على صورة المنتج
const rot=$('#rotateImg'); if(rot){let down=false,sx=0,deg=0;
 rot.addEventListener('pointerdown',e=>{down=true;sx=e.clientX});
 addEventListener('pointerup',()=>down=false);
 addEventListener('pointermove',e=>{if(!down)return;deg+=(e.clientX-sx)*.6;sx=e.clientX;rot.style.transform=`perspective(900px) rotateY(${deg}deg)`});}
// نافذة خصم منبثقة
const pop=$('#discountPopup');
if(pop&&!sessionStorage.getItem('pop'))setTimeout(()=>{new bootstrap.Modal(pop).show();sessionStorage.setItem('pop','1')},(+pop.dataset.delay||5)*1000);
// دليل مقاسات تفاعلي
const sg=$('#sizeGuideCm'); if(sg)sg.addEventListener('input',()=>{const cm=parseFloat(sg.value);const out=$('#sizeGuideOut');
 const map=[[24.5,40],[25.2,41],[25.7,42],[26.4,43],[27.1,44],[27.8,45],[28.5,46]];
 const f=map.find(m=>cm<=m[0]); out.textContent=cm?(f?('مقاسك المقترح: '+f[1]):'مقاسك أكبر من 46'):'';});
})();
