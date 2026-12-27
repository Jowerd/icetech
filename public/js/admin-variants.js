(() => {
    const editor = document.querySelector('.variant-editor');
    const groups = editor.querySelector('#variantGroups');
    let nextGroup = groups.children.length;

    function renderGroup(group) {
        const title = group.querySelector('[data-group-name]').value.trim();
        const examples = { 'ძაბვა': '220 V', 'ფერი': 'ვერცხლისფერი', 'ზომა': '60 × 80 სმ' };
        const swatches = group.querySelector('[data-swatches]').checked;
        group.querySelectorAll('.variant-option').forEach(row => {
            row.querySelector('[type=color]').disabled = !swatches;
            row.querySelector('[type=text]').placeholder = examples[title] ? 'მაგ. ' + examples[title] : 'ვარიანტის სახელი';
        });
    }

    function clone(selector, groupIndex, optionIndex) {
        const element = editor.querySelector(selector).content.firstElementChild.cloneNode(true);
        element.querySelectorAll('[name]').forEach(field => {
            field.name = field.name.replace('__group__', groupIndex).replace('__option__', optionIndex);
        });
        return element;
    }

    function addOption(group) {
        const rows = group.querySelector('.variant-options');
        const next = Number(rows.dataset.next ?? rows.children.length);
        const row = clone('#variantOptionTemplate', group.dataset.group, next);
        rows.dataset.next = next + 1;
        rows.append(row);
        renderGroup(group);
        row.querySelector('[type=text]').focus();
    }

    function addGroup(title) {
        if (title) {
            const existing = [...groups.children].find(group => group.querySelector('[data-group-name]').value.trim() === title);
            if (existing) return addOption(existing);
        }
        const group = clone('#variantGroupTemplate', nextGroup);
        group.dataset.group = nextGroup++;
        const name = group.querySelector('[data-group-name]');
        name.value = title;
        group.querySelector('[data-swatches]').checked = title === 'ფერი';
        groups.append(group);
        addOption(group);
        if (!title) name.focus();
    }

    editor.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        const group = button.closest('.variant-group');
        if (button.matches('[data-add-group]')) addGroup(button.dataset.addGroup);
        if (button.matches('[data-add-option]')) addOption(group);
        if (button.matches('[data-remove-group]') && confirm('წავშალოთ ჯგუფი ყველა ვარიანტთან ერთად?')) group.remove();
        if (button.matches('[data-remove-option]')) {
            button.closest('.variant-option').remove();
            if (!group.querySelector('.variant-option')) group.remove();
        }
        if (button.matches('[data-clear-photo]')) {
            const photo = button.closest('.variant-photo');
            photo.querySelector('[type=file]').value = '';
            photo.querySelector('[type=hidden]').value = '1';
            photo.querySelector('img').hidden = button.hidden = true;
        }
    });

    groups.addEventListener('input', event => {
        if (event.target.matches('[data-swatches], [data-group-name]')) renderGroup(event.target.closest('.variant-group'));
    });
    groups.addEventListener('change', event => {
        const file = event.target.files?.[0];
        if (!file) return;
        const photo = event.target.closest('.variant-photo');
        const preview = photo.querySelector('img');
        const url = URL.createObjectURL(file);
        preview.onload = () => URL.revokeObjectURL(url);
        preview.src = url;
        photo.querySelector('[type=hidden]').value = '0';
        preview.hidden = photo.querySelector('button').hidden = false;
    });

    [...groups.children].forEach(renderGroup);
})();
