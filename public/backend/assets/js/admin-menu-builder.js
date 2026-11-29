const menuTree = document.getElementById('menuItemsTree');

window.menuToggleSelectAll = function(master, panelId) {
    const panel = document.getElementById(panelId);
    if (!panel) return;
    const activePane = panel.querySelector('.tab-pane.active') || panel;
    activePane.querySelectorAll('.menu-item-chk').forEach(cb => {
        const row = cb.closest('.menu-search-choice');
        if (!row || row.style.display !== 'none') {
            cb.checked = master.checked;
        }
    });
};

window.menuFilterChoices = function(input) {
    const q = input.value.toLowerCase().trim();
    const list = input.parentElement.querySelector('.menu-search-list');
    if (!list) return;
    list.querySelectorAll('.menu-search-choice').forEach(choice => {
        choice.style.display = choice.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
};

try {
    const savedPanels = JSON.parse(localStorage.getItem('menu_screen_options') || '{}');
    document.querySelectorAll('[data-menu-panel]').forEach(input => {
        const key = input.dataset.menuPanel;
        if (Object.prototype.hasOwnProperty.call(savedPanels, key)) {
            input.checked = Boolean(savedPanels[key]);
        }
        const target = document.getElementById(key);
        if (target) target.hidden = !input.checked;
        input.addEventListener('change', () => {
            if (target) target.hidden = !input.checked;
            try {
                const current = JSON.parse(localStorage.getItem('menu_screen_options') || '{}');
                current[key] = input.checked;
                localStorage.setItem('menu_screen_options', JSON.stringify(current));
            } catch (e) {}
        });
    });
} catch (e) {}

if (menuTree) {
    const form = document.getElementById('saveMenuForm');
    const items = () => [...menuTree.querySelectorAll('.menu-builder-item')];
    const parentOf = item => item.parentElement.closest('.menu-builder-item');
    const childList = item => item.querySelector(':scope > .menu-builder-list');
    const inputFor = item => item.querySelector(':scope > .menu-item-fields .menu-label-input');
    const classInputFor = item => item.querySelector(':scope > .menu-item-fields .menu-class-input');
    let dragging = null;
    let startX = 0;
    let dropTarget = null;

    function syncControls() {
        const all = items();
        all.forEach(item => {
            const parent = parentOf(item);
            const siblings = [...item.parentElement.children];
            const parentSelect = item.querySelector(':scope > .menu-item-fields .menu-parent-select');
            const orderSelect = item.querySelector(':scope > .menu-item-fields .menu-order-select');
            parentSelect.replaceChildren(new Option('No parent', ''));
            all.filter(candidate => !item.contains(candidate)).forEach(candidate => {
                parentSelect.add(new Option(inputFor(candidate).value, candidate.dataset.id));
            });
            parentSelect.value = parent?.dataset.id ?? '';
            orderSelect.replaceChildren(...siblings.map((sibling, index) =>
                new Option((index + 1) + ' of ' + siblings.length, index, false, sibling === item)
            ));
            item.querySelector(':scope > .menu-builder-row .menu-sub-item').hidden = !parent;
        });
    }

    function moved() {
        syncControls();
        form.elements.namedItem('name').dispatchEvent(new Event('change', { bubbles: true }));
    }

    menuTree.addEventListener('click', event => {
        const toggle = event.target.closest('.menu-item-toggle');
        if (toggle) {
            const fields = document.getElementById(toggle.getAttribute('aria-controls'));
            fields.hidden = !fields.hidden;
            toggle.setAttribute('aria-expanded', String(!fields.hidden));
        }

        const remove = event.target.closest('.menu-remove-item');
        if (remove) {
            showCustomConfirm('Remove menu item?', 'Any submenu items will move up one level.',
                () => document.getElementById(remove.dataset.removeForm).submit(), { confirmText: 'Remove' });
        }
    });

    menuTree.addEventListener('input', event => {
        if (!event.target.matches('.menu-label-input')) return;
        const item = event.target.closest('.menu-builder-item');
        item.querySelector(':scope > .menu-builder-row .menu-item-title').textContent = event.target.value;
    });

    menuTree.addEventListener('change', event => {
        const control = event.target;
        const item = control.closest('.menu-builder-item');
        if (control.matches('.menu-parent-select')) {
            const parent = items().find(candidate => candidate.dataset.id === control.value);
            (parent ? childList(parent) : menuTree).append(item);
            moved();
        } else if (control.matches('.menu-order-select')) {
            const siblings = [...item.parentElement.children].filter(sibling => sibling !== item);
            item.parentElement.insertBefore(item, siblings[Number(control.value)] ?? null);
            moved();
        } else if (control.matches('.menu-label-input')) {
            syncControls();
        }
    });

    function clearDropTarget() {
        dropTarget?.row.removeAttribute('data-drop-position');
        dropTarget = null;
    }

    menuTree.addEventListener('dragstart', event => {
        const handle = event.target.closest('.menu-drag-handle');
        if (!handle) return;
        dragging = handle.closest('.menu-builder-item');
        startX = event.clientX;
        event.dataTransfer.setData('text/plain', dragging.dataset.id);
        event.dataTransfer.effectAllowed = 'move';
    });

    function findRowAtY(clientY) {
        const rows = [...menuTree.querySelectorAll('.menu-builder-row')];
        for (const r of rows) {
            const rect = r.getBoundingClientRect();
            if (clientY >= rect.top - 4 && clientY <= rect.bottom + 4) {
                return r;
            }
        }
        return null;
    }

    menuTree.addEventListener('dragover', event => {
        clearDropTarget();
        if (!dragging) return;
        const row = event.target.closest('.menu-builder-row') || findRowAtY(event.clientY);
        if (!row) return;
        const target = row.closest('.menu-builder-item');
        const distance = event.clientX - startX;
        const prevSibling = dragging.previousElementSibling;
        const indentSelf = target === dragging && distance >= 28 && prevSibling && prevSibling.classList.contains('menu-builder-item');
        const outdentSelf = distance <= -28 && Boolean(parentOf(dragging)) && (target === dragging || dragging.contains(target) || target === parentOf(dragging));
        if (dragging.contains(target) && !indentSelf && !outdentSelf) return;

        event.preventDefault();
        const bounds = row.getBoundingClientRect();
        let position;
        if (indentSelf) {
            position = 'indent';
        } else if (outdentSelf || (distance <= -28 && parentOf(target))) {
            position = 'out';
        } else if (distance >= 28 || (target !== dragging && event.clientX - bounds.left >= 60)) {
            position = 'inside';
        } else {
            position = event.clientY < bounds.top + bounds.height / 2 ? 'before' : 'after';
        }
        row.dataset.dropPosition = position;
        dropTarget = { row, target, position };
    });

    menuTree.addEventListener('drop', event => {
        if (!dragging || !dropTarget) return;
        event.preventDefault();
        const { target, position } = dropTarget;
        if (position === 'indent' && dragging.previousElementSibling) {
            childList(dragging.previousElementSibling).append(dragging);
        } else if (position === 'inside') {
            childList(target).append(dragging);
        } else if (position === 'out') {
            const parent = parentOf(dragging) || parentOf(target);
            if (parent) parent.after(dragging);
        } else if (position === 'before') {
            target.before(dragging);
        } else if (position === 'after') {
            target.after(dragging);
        }
        clearDropTarget();
        dragging = null;
        moved();
    });

    menuTree.addEventListener('dragend', () => {
        clearDropTarget();
        dragging = null;
    });

    form.addEventListener('submit', () => {
        document.getElementById('menuStructureInput').value = JSON.stringify(items().map(item => ({
            id: Number(item.dataset.id),
            parent_id: parentOf(item) ? Number(parentOf(item).dataset.id) : null,
            title: inputFor(item).value.trim(),
            css_class: classInputFor(item)?.value.trim() || null,
        })));
    });

    // Expose a hidden label before native validation tries to focus it.
    form.addEventListener('invalid', event => {
        const fields = event.target.closest('.menu-item-fields');
        if (!fields) return;
        fields.hidden = false;
        fields.previousElementSibling.querySelector('.menu-item-toggle').setAttribute('aria-expanded', 'true');
    }, true);

    syncControls();
}
