document.querySelectorAll('[data-process-repeater]').forEach(repeater => {
    const rows = repeater.querySelector('[data-process-rows]');
    const template = repeater.querySelector('[data-process-template]');
    const add = repeater.querySelector('[data-process-add]');

    function refresh() {
        [...rows.children].forEach((row, index) => {
            row.querySelectorAll('input, textarea').forEach(field => {
                field.name = field.name.replace(/^steps\[[^\]]+\]/, 'steps[' + index + ']');
            });
        });
        add.disabled = rows.children.length >= 30;
    }

    function markChanged() {
        repeater.querySelector('[name="steps_present"]').dispatchEvent(new Event('change', { bubbles: true }));
    }

    add.addEventListener('click', () => {
        const row = template.content.cloneNode(true);
        const title = row.querySelector('input');
        rows.append(row);
        refresh();
        markChanged();
        title.focus();
    });

    rows.addEventListener('click', event => {
        const button = event.target.closest('[data-process-remove]');
        if (!button) return;
        button.closest('[data-process-row]').remove();
        refresh();
        markChanged();
        add.focus();
    });

    refresh();
});
