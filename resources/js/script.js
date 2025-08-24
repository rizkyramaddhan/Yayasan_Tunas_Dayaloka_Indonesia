alert('Halo, dunia!');

(function(){
const toggle = document.querySelector('.nav-toggle');
const nav = document.getElementById('primary-nav');
if(!toggle || !nav) return;


const setExpanded = (open)=>{
toggle.setAttribute('aria-expanded', String(open));
toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
nav.classList.toggle('open', open);
};


toggle.addEventListener('click', ()=>{
const open = toggle.getAttribute('aria-expanded') === 'false';
setExpanded(open);
});


// Tutup saat klik di luar nav (mobile)
document.addEventListener('click', (e)=>{
const isInside = nav.contains(e.target) || toggle.contains(e.target);
const isOpen = nav.classList.contains('open');
if(isOpen && !isInside) setExpanded(false);
});


// Tutup dengan Escape
document.addEventListener('keydown', (e)=>{
if(e.key === 'Escape') setExpanded(false);
});
})();