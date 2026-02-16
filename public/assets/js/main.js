document.querySelectorAll('[data-slug-source]').forEach((source) => {
  source.addEventListener('input', () => {
    const target = document.querySelector(source.dataset.slugTarget);
    if (!target || target.dataset.edited === '1') return;
    target.value = source.value.toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/[\s-]+/g, '-').replace(/^-+|-+$/g, '');
  });
});

document.querySelectorAll('[data-slug-manual]').forEach((input) => {
  input.addEventListener('input', () => { input.dataset.edited = '1'; });
});
