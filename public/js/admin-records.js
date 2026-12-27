const search = document.getElementById('recordSearch');
const category = document.getElementById('categoryFilter');
const visibility = document.getElementById('visibilityFilter');
const rows = document.querySelectorAll('[data-record]');

function filterRecords() {
    const query = search.value.trim().toLowerCase();
    let count = 0;
    for (const row of rows) {
        row.hidden = !row.dataset.record.toLowerCase().includes(query)
            || Boolean(category?.value && category.value !== row.dataset.category)
            || Boolean(visibility?.value && visibility.value !== row.dataset.visible);
        if (!row.hidden) count++;
    }
    document.getElementById('recordCount').textContent = count;
    document.getElementById('noRecords').hidden = count > 0;
}

search.addEventListener('input', filterRecords);
category?.addEventListener('change', filterRecords);
visibility?.addEventListener('change', filterRecords);
filterRecords();

document.getElementById('productList')?.addEventListener('submit', async event => {
    const form = event.target;
    if (!form.matches('.visibility-form')) return;
    event.preventDefault();

    const button = form.querySelector('button');
    const row = form.closest('[data-record]');
    const feedback = document.getElementById('visibilityFeedback');
    const body = new FormData(form);
    button.disabled = true;
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body,
        });
        if (!response.ok) throw new Error();
        const { is_visible: visible } = await response.json();
        if (typeof visible !== 'boolean') throw new Error();
        row.dataset.visible = visible ? '1' : '0';
        form.elements.is_visible.value = visible ? '0' : '1';
        row.querySelector('.hidden-status').hidden = visible;
        button.querySelector('i').className = visible ? 'bi bi-eye-slash' : 'bi bi-eye';
        button.querySelector('span').textContent = visible ? 'დამალვა' : 'გამოჩენა';
        feedback.className = 'visually-hidden';
        feedback.textContent = row.querySelector('.product-label').textContent
            + (visible ? ' გამოჩნდა საიტზე.' : ' დაიმალა საიტიდან.');
        filterRecords();
        if (row.hidden) visibility.focus({ preventScroll: true });
    } catch {
        feedback.className = 'alert alert-danger';
        feedback.textContent = 'ხილვადობის ცვლილება ვერ დადასტურდა. განაახლეთ გვერდი და სცადეთ ხელახლა.';
        feedback.scrollIntoView({ block: 'nearest' });
    } finally {
        button.disabled = false;
    }
});
