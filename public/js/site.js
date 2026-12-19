(() => {
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];

const yr = $('#yr'); if (yr) yr.textContent = new Date().getFullYear();

// Image fallback
$$('img').forEach(img => img.addEventListener('error', () => { img.style.opacity = 0; }));

// Preloader
const pre = $('#preloader');
if (pre) {
  window.addEventListener('load', () => setTimeout(() => pre.classList.add('hide'), 300));
  setTimeout(() => pre.classList.add('hide'), 3000);
}

// Header scroll + to-top
const header = $('#header'), toTop = $('#toTop');
const onScroll = () => {
  const y = window.scrollY;
  header && header.classList.toggle('scrolled', y > 60);
  toTop && toTop.classList.toggle('show', y > 600);
};
window.addEventListener('scroll', onScroll); onScroll();
if (toTop) toTop.onclick = () => window.scrollTo({ top: 0 });

// Mobile menu
const hb = $('#hamburger'), mm = $('#mobileMenu');
if (hb && mm) {
  const closeMenu = () => { hb.classList.remove('open'); mm.classList.remove('open'); document.body.style.overflow = ''; };
  hb.onclick = () => { hb.classList.add('open'); mm.classList.add('open'); document.body.style.overflow = 'hidden'; };
  $('#mmClose').onclick = closeMenu;
  mm.addEventListener('click', e => { if (e.target === mm) closeMenu(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });
  $$(':scope > a', mm).forEach((a, i) => { a.style.transitionDelay = (i * 0.05 + .2) + 's'; a.addEventListener('click', closeMenu); });
}

// Hero slider
const slides = $$('.slide'), dotsWrap = $('#dots');
if (slides.length && dotsWrap) {
  let si = 0, sTimer;
  slides.forEach((_, i) => { const b = document.createElement('button'); b.setAttribute('aria-label', 'Slide ' + (i + 1)); b.onclick = () => go(i, true); dotsWrap.appendChild(b); });
  const dots = $$('button', dotsWrap);
  function go(n, manual) {
    slides[si].classList.remove('active'); dots[si].classList.remove('active');
    si = (n + slides.length) % slides.length;
    slides[si].classList.add('active'); dots[si].classList.add('active');
    if (manual) { clearInterval(sTimer); sTimer = setInterval(() => go(si + 1), 6000); }
  }
  dots[0].classList.add('active');
  if (slides.length > 1) sTimer = setInterval(() => go(si + 1), 6000);
}

// Typing effect
const typed = $('#typed');
if (typed) {
  let words; try { words = JSON.parse(typed.dataset.words || '[]'); } catch (e) { words = []; }
  if (words.length > 1) {
    let wi = 0, ci = words[0].length, del = true;
    const type = () => {
      typed.textContent = words[wi].slice(0, ci);
      if (del) { ci--; if (ci < 0) { del = false; wi = (wi + 1) % words.length; ci = 0; } }
      else { ci++; if (ci > words[wi].length) { del = true; setTimeout(type, 1800); return; } }
      setTimeout(type, del ? 45 : 95);
    };
    setTimeout(type, 2500);
  }
}

// Falling petals
const petals = $('#petals');
if (petals) {
  const petal = () => {
    if (document.hidden) return;
    const p = document.createElement('div');
    p.className = 'petal' + (Math.random() > .5 ? ' g' : '');
    p.style.left = Math.random() * 100 + '%';
    p.style.setProperty('--x', (Math.random() * 200 - 100) + 'px');
    const d = 6 + Math.random() * 6;
    p.style.animationDuration = d + 's';
    p.style.transform = `scale(${.6 + Math.random() * .7})`;
    petals.appendChild(p);
    setTimeout(() => p.remove(), d * 1000);
  };
  setInterval(petal, window.innerWidth < 600 ? 700 : 350);
}

// Reveal on scroll + counters
const io = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (!e.isIntersecting) return;
    e.target.classList.add('in');
    $$('.count', e.target).forEach(c => {
      const to = +c.dataset.to; let n = 0; const step = Math.max(1, Math.ceil(to / 70));
      const t = setInterval(() => { n += step; if (n >= to) { n = to; clearInterval(t); } c.textContent = n.toLocaleString('en-IN'); }, 25);
    });
    io.unobserve(e.target);
  });
}, { threshold: .12 });
$$('.reveal').forEach(el => {
  const sib = [...el.parentElement.children].filter(c => c.classList.contains('reveal'));
  el.style.transitionDelay = (sib.indexOf(el) % 4) * 0.12 + 's';
  io.observe(el);
});

// Gallery filter + lightbox
const gItems = $$('.g-item');
$$('.filters button').forEach(b => b.onclick = () => {
  $('.filters .active').classList.remove('active'); b.classList.add('active');
  $$('#gallery-grid .g-item').forEach(g => g.classList.toggle('hide', b.dataset.f !== 'all' && g.dataset.c !== b.dataset.f));
});
const lb = $('#lightbox');
if (lb && gItems.length) {
  const lbImg = $('img', lb);
  let li = 0, group = [];
  // Each grid (portfolio, venues) is its own lightbox group
  const visible = g => [...g.parentElement.children].filter(x => x.classList.contains('g-item') && !x.classList.contains('hide'));
  const showLb = i => { li = (i + group.length) % group.length; const im = $('img', group[li]); lbImg.src = im.dataset.full || im.src; lbImg.alt = im.alt; };
  gItems.forEach(g => g.onclick = () => { group = visible(g); showLb(group.indexOf(g)); lb.classList.add('open'); });
  $('.lb-close', lb).onclick = () => lb.classList.remove('open');
  $('.lb-prev', lb).onclick = e => { e.stopPropagation(); showLb(li - 1); };
  $('.lb-next', lb).onclick = e => { e.stopPropagation(); showLb(li + 1); };
  lb.onclick = e => { if (e.target === lb) lb.classList.remove('open'); };
  document.addEventListener('keydown', e => {
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') lb.classList.remove('open');
    if (e.key === 'ArrowLeft') showLb(li - 1);
    if (e.key === 'ArrowRight') showLb(li + 1);
  });
}

// YouTube videos: load the player only when clicked
$$('.video-frame[data-embed]').forEach(btn => btn.addEventListener('click', () => {
  const f = document.createElement('iframe');
  f.src = btn.dataset.embed;
  f.title = 'YouTube video';
  f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
  f.allowFullscreen = true;
  btn.replaceWith(f);
}, { once: true }));

// Testimonials slider
const track = $('#testiTrack');
if (track && track.children.length) {
  const tCount = track.children.length;
  let ti = 0, tTimer;
  const tGo = n => { ti = (n + tCount) % tCount; track.style.transform = `translateX(-${ti * 100}%)`; };
  const tAuto = () => { clearInterval(tTimer); tTimer = setInterval(() => tGo(ti + 1), 5500); };
  $('#tPrev').onclick = () => { tGo(ti - 1); tAuto(); };
  $('#tNext').onclick = () => { tGo(ti + 1); tAuto(); };
  let tx = 0;
  track.addEventListener('touchstart', e => tx = e.touches[0].clientX, { passive: true });
  track.addEventListener('touchend', e => { const d = e.changedTouches[0].clientX - tx; if (Math.abs(d) > 50) { tGo(ti + (d < 0 ? 1 : -1)); tAuto(); } });
  tAuto();
}

// FAQ accordion
const accs = $$('.acc');
accs.forEach(a => $('.acc-h', a).onclick = () => {
  const open = a.classList.contains('open');
  accs.forEach(x => { x.classList.remove('open'); $('.acc-b', x).style.maxHeight = null; });
  if (!open) { a.classList.add('open'); const b = $('.acc-b', a); b.style.maxHeight = b.scrollHeight + 'px'; }
});
if (accs.length) $('.acc-h', accs[0]).click();

// Package buttons prefill
$$('[data-pkg]').forEach(b => b.addEventListener('click', () => {
  const m = $('#fMsg'); if (m) m.value = `I'm interested in the ${b.dataset.pkg} package.`;
}));
})();
