@push('head')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
(() => {
  // Rich text editors
  const editors = [];
  document.querySelectorAll('.rte').forEach(el => {
    const ta = document.getElementById(el.dataset.target);
    const q = new Quill(el, {
      theme: 'snow',
      placeholder: 'Write something beautiful...',
      modules: { toolbar: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline'], [{ list: 'ordered' }, { list: 'bullet' }], ['blockquote', 'link', 'image'], [{ align: [] }], ['clean']] }
    });
    q.clipboard.dangerouslyPasteHTML(ta.value || '');
    editors.push([q, ta]);
  });
  document.querySelectorAll('form').forEach(f => f.addEventListener('submit', () => {
    editors.forEach(([q, ta]) => { ta.value = q.getText().trim() ? q.root.innerHTML : ''; });
  }));

  // Icon picker
  document.querySelectorAll('.icon-inp').forEach(w => {
    const inp = w.querySelector('.icon-src'), pv = w.querySelector('.pv i');
    const sync = () => pv.className = inp.value;
    inp.addEventListener('input', sync);
    w.parentElement.querySelectorAll('[data-icon]').forEach(b => b.onclick = () => { inp.value = b.dataset.icon; sync(); });
  });

  // Image fields: preview for file + URL, drag & drop
  document.querySelectorAll('.img-field').forEach(w => {
    const pv = w.querySelector('.img-pv'), file = w.querySelector('.img-file'), url = w.querySelector('.img-url'), drop = w.querySelector('.drop');
    const show = src => { let im = pv.querySelector('img'); if (!src) { im && im.remove(); return; } if (!im) { im = document.createElement('img'); pv.prepend(im); } im.src = src; };
    file.addEventListener('change', () => {
      if (!file.files[0]) return;
      show(URL.createObjectURL(file.files[0]));
      drop.querySelector('span').textContent = '✓ ' + file.files[0].name;
    });
    url.addEventListener('input', () => { if (!file.files.length) show(/^(https?:)?\/\//.test(url.value) ? url.value : (url.value ? pv.querySelector('img')?.src : '')); });
    ['dragover', 'dragenter'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.add('over'); }));
    ['dragleave', 'drop'].forEach(ev => drop.addEventListener(ev, () => drop.classList.remove('over')));
    drop.addEventListener('drop', e => { e.preventDefault(); if (e.dataTransfer.files.length) { file.files = e.dataTransfer.files; file.dispatchEvent(new Event('change')); } });
  });
})();
</script>
@endpush
