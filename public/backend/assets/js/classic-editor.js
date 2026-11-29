function safeEditorUrl(value, link = true) {
    if (/[\x00-\x20\\]/.test(value)) return false;
    return /^https?:\/\/[^/]+/i.test(value) || /^\/(?!\/)/.test(value)
        || (link && /^(?:#|mailto:|tel:)/i.test(value));
}

function cleanEditorHtml(html) {
    const body = new DOMParser().parseFromString(html, 'text/html').body;
    const allowed = new Set('p div br h1 h2 h3 h4 h5 h6 b strong i em u s blockquote ul ol li a img hr pre code table thead tbody tr th td'.split(' '));
    body.querySelectorAll('script,style,iframe,object,svg,math,template').forEach(node => node.remove());
    body.querySelectorAll('*').forEach(node => {
        const tag = node.localName;
        if (!allowed.has(tag)) {
            node.replaceWith(...node.childNodes);
            return;
        }
        [...node.attributes].forEach(attribute => {
            const { name, value } = attribute;
            const safe = (name === 'style' && /^text-align:\s*(left|right|center|justify);?$/i.test(value))
                || (tag === 'a' && name === 'href' && safeEditorUrl(value))
                || (tag === 'img' && ((name === 'src' && safeEditorUrl(value, false)) || name === 'alt'));
            if (!safe) node.removeAttribute(name);
        });
    });
    return body.innerHTML;
}

document.querySelectorAll('.classic-editor').forEach(editor => {
    const textarea = editor.querySelector('textarea');
    const visual = editor.querySelector('[data-rich-visual]');
    const toolbar = editor.querySelector('[data-rich-controls]');
    const format = editor.querySelector('[data-rich-format]');
    const status = editor.querySelector('[data-rich-status]');
    const linkFields = editor.querySelector('[data-rich-link-fields]');
    const linkInput = linkFields.querySelector('input');
    const mediaButton = editor.querySelector('[data-rich-media]');
    let mode = 'visual';
    let range = null;

    function updateWords() {
        const text = mode === 'visual' ? visual.innerText :
            new DOMParser().parseFromString(textarea.value, 'text/html').body.textContent;
        const count = text.trim().split(/\s+/).filter(Boolean).length;
        status.textContent = count + (count === 1 ? ' word' : ' words');
    }

    function syncVisual() {
        textarea.value = visual.textContent.trim() || visual.querySelector('img') ? cleanEditorHtml(visual.innerHTML) : '';
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
    }

    function setMode(next, focus = true) {
        if (next !== mode) {
            if (next === 'code') {
                syncVisual();
            } else {
                visual.innerHTML = cleanEditorHtml(textarea.value);
                range = null;
            }
            mode = next;
        }
        visual.hidden = next !== 'visual';
        textarea.hidden = next !== 'code';
        format.hidden = next !== 'visual';
        if (mediaButton) mediaButton.hidden = next !== 'visual';
        linkFields.hidden = true;
        editor.querySelectorAll('[data-rich-mode]').forEach(button => {
            button.setAttribute('aria-pressed', String(button.dataset.richMode === mode));
        });
        updateWords();
        if (focus) (mode === 'visual' ? visual : textarea).focus();
    }

    function restoreSelection() {
        visual.focus();
        const selection = window.getSelection();
        if (range && visual.contains(range.commonAncestorContainer)) {
            selection.removeAllRanges();
            selection.addRange(range);
        }
    }

    function command(name, value = null) {
        restoreSelection();
        document.execCommand(name, false, value);
        syncVisual();
    }

    toolbar.hidden = false;
    status.hidden = false;
    setMode('visual', false);
    document.addEventListener('selectionchange', () => {
        const selection = window.getSelection();
        if (selection.rangeCount && visual.contains(selection.anchorNode) && visual.contains(selection.focusNode)) {
            range = selection.getRangeAt(0).cloneRange();
        }
    });
    editor.querySelectorAll('[data-rich-mode]').forEach(button => {
        button.addEventListener('click', () => setMode(button.dataset.richMode));
    });
    editor.querySelectorAll('[data-rich-command]').forEach(button => {
        button.addEventListener('mousedown', event => event.preventDefault());
        button.addEventListener('click', () => command(button.dataset.richCommand));
    });
    editor.querySelector('[data-rich-block]').addEventListener('change', event => {
        command('formatBlock', event.target.value);
    });

    visual.addEventListener('input', syncVisual);
    visual.addEventListener('paste', event => {
        event.preventDefault();
        command('insertText', event.clipboardData.getData('text/plain'));
    });
    visual.addEventListener('drop', event => event.preventDefault());
    textarea.addEventListener('input', updateWords);
    textarea.addEventListener('invalid', () => setMode('code', false));

    editor.querySelector('[data-rich-link]').addEventListener('click', () => {
        linkFields.hidden = !linkFields.hidden;
        if (!linkFields.hidden) linkInput.focus();
    });
    editor.querySelector('[data-rich-link-apply]').addEventListener('click', () => {
        const url = linkInput.value.trim();
        if (!safeEditorUrl(url)) {
            linkInput.setCustomValidity('Enter an HTTP(S) URL, site path, email, phone or page anchor.');
            linkInput.reportValidity();
            linkInput.setCustomValidity('');
            return;
        }
        restoreSelection();
        if (window.getSelection().isCollapsed) {
            const link = document.createElement('a');
            link.href = url;
            link.textContent = url;
            command('insertHTML', link.outerHTML);
        } else {
            command('createLink', url);
        }
        linkFields.hidden = true;
        linkInput.value = '';
    });

    if (mediaButton) {
        const mediaInput = editor.querySelector('input[type="hidden"]');
        mediaButton.addEventListener('click', () => openMediaPicker(mediaInput.id));
        mediaInput.addEventListener('change', () => {
            if (!mediaInput.value) return;
            const source = new URL(mediaInput.value, editor.dataset.mediaBase).href;
            if (safeEditorUrl(source, false)) command('insertImage', source);
            mediaInput.value = '';
        });
    }

    const fullscreen = editor.querySelector('[data-rich-fullscreen]');
    const toggleScreen = () => {
        const active = editor.classList.toggle('rich-editor-fullscreen');
        fullscreen.setAttribute('aria-pressed', String(active));
        const label = active ? 'Exit full screen' : 'Full screen';
        fullscreen.title = label;
        fullscreen.setAttribute('aria-label', label);
        fullscreen.querySelector('[data-fullscreen-enter]').hidden = active;
        fullscreen.querySelector('[data-fullscreen-exit]').hidden = !active;
    };
    fullscreen.addEventListener('click', toggleScreen);
    editor.addEventListener('keydown', event => {
        if (event.key === 'Escape' && editor.classList.contains('rich-editor-fullscreen')) toggleScreen();
    });
});
document.querySelectorAll('.cms-editor-layout').forEach(layout => {
    const form = layout.closest('form');
    let openingTab = false;
    form.addEventListener('invalid', event => {
        if (openingTab) return;
        openingTab = true;
        queueMicrotask(() => { openingTab = false; });
        const pane = event.target.closest('.tab-pane');
        if (!pane || pane.classList.contains('active')) return;
        const tab = layout.querySelector('[data-bs-target="#' + pane.id + '"]');
        if (!tab) return;
        const focusField = () => event.target.focus();
        tab.addEventListener('shown.bs.tab', focusField, { once: true });
        bootstrap.Tab.getOrCreateInstance(tab).show();
    }, true);
});

document.querySelectorAll('[data-editor-sidebar]').forEach(sidebar => {
    const panels = [...sidebar.querySelectorAll(':scope > [data-editor-panel]')];
    const key = 'sayo.editor.sidebar.' + sidebar.dataset.editorSidebar;
    const collapseKey = 'sayo.editor.collapsed.' + sidebar.dataset.editorSidebar;
    if (panels.length < 1) return;

    try {
        const savedOrder = JSON.parse(localStorage.getItem(key) || '[]');
        const ordered = savedOrder.map(id => panels.find(panel => panel.dataset.editorPanel === id)).filter(Boolean);
        ordered.concat(panels.filter(panel => !ordered.includes(panel))).forEach(panel => sidebar.append(panel));
    } catch {
        // The default panel order is used when storage is unavailable.
    }

    let collapsedSet = new Set();
    try {
        collapsedSet = new Set(JSON.parse(localStorage.getItem(collapseKey) || '[]'));
    } catch {
        collapsedSet = new Set();
    }

    function saveOrder() {
        try {
            localStorage.setItem(key, JSON.stringify([...sidebar.children].map(panel => panel.dataset.editorPanel)));
        } catch {
            // Ordering still works for this page when storage is unavailable.
        }
        syncMoveButtons();
    }

    function saveCollapsed() {
        try {
            localStorage.setItem(collapseKey, JSON.stringify([...collapsedSet]));
        } catch {
            // Collapse state still works for this session when storage is unavailable.
        }
    }

    function syncMoveButtons() {
        const current = [...sidebar.querySelectorAll(':scope > [data-editor-panel]')];
        current.forEach((panel, idx) => {
            const upBtn = panel.querySelector('.editor-panel-btn[data-move="up"]');
            const downBtn = panel.querySelector('.editor-panel-btn[data-move="down"]');
            if (upBtn) upBtn.disabled = idx === 0;
            if (downBtn) downBtn.disabled = idx === current.length - 1;
        });
    }

    panels.forEach(panel => {
        const header = panel.querySelector('.apex-card-header');
        const body = panel.querySelector(':scope > .apex-card-body');
        if (!header) return;

        header.classList.add('editor-panel-handle');
        header.tabIndex = 0;
        header.setAttribute('aria-label', header.textContent.trim().replace(/\s+/g, ' ') + '. Drag to reorder.');
        header.setAttribute('aria-keyshortcuts', 'Alt+ArrowUp Alt+ArrowDown');

        // Remove legacy tiny triangle spans if present
        header.querySelectorAll('span[title="Drag to reorder"]').forEach(el => el.remove());

        if (!header.querySelector('.editor-panel-controls')) {
            const controls = document.createElement('div');
            controls.className = 'editor-panel-controls';
            controls.innerHTML = `
                <button type="button" class="editor-panel-btn" data-move="up" title="Move up" aria-label="Move box up">
                    <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
                </button>
                <button type="button" class="editor-panel-btn" data-move="down" title="Move down" aria-label="Move box down">
                    <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                </button>
            `;
            header.append(controls);

            const panelId = panel.dataset.editorPanel;
            const applyCollapsed = (isCollapsed, animate = false) => {
                if (!body) return;
                if (!animate) {
                    body.hidden = isCollapsed;
                    panel.classList.toggle('is-collapsed', isCollapsed);
                    header.setAttribute('aria-expanded', String(!isCollapsed));
                    return;
                }

                body.style.overflow = 'hidden';
                if (isCollapsed) {
                    const startH = body.scrollHeight;
                    body.style.height = startH + 'px';
                    body.style.opacity = '1';
                    body.offsetHeight;
                    body.style.transition = 'height 220ms ease, opacity 180ms ease';
                    requestAnimationFrame(() => {
                        body.style.height = '0px';
                        body.style.opacity = '0';
                    });
                    body.addEventListener('transitionend', function handler(e) {
                        if (e.propertyName !== 'height') return;
                        body.removeEventListener('transitionend', handler);
                        body.hidden = true;
                        body.style.height = '';
                        body.style.overflow = '';
                        body.style.transition = '';
                        body.style.opacity = '';
                    });
                } else {
                    body.hidden = false;
                    const targetH = body.scrollHeight;
                    body.style.height = '0px';
                    body.style.opacity = '0';
                    body.offsetHeight;
                    body.style.transition = 'height 220ms ease, opacity 180ms ease';
                    requestAnimationFrame(() => {
                        body.style.height = targetH + 'px';
                        body.style.opacity = '1';
                    });
                    body.addEventListener('transitionend', function handler(e) {
                        if (e.propertyName !== 'height') return;
                        body.removeEventListener('transitionend', handler);
                        body.style.height = '';
                        body.style.overflow = '';
                        body.style.transition = '';
                        body.style.opacity = '';
                    });
                }
                panel.classList.toggle('is-collapsed', isCollapsed);
                header.setAttribute('aria-expanded', String(!isCollapsed));
            };

            if (panelId && collapsedSet.has(panelId)) {
                applyCollapsed(true, false);
            } else {
                header.setAttribute('aria-expanded', 'true');
            }

            panel._toggleCollapse = () => {
                const nextState = !panel.classList.contains('is-collapsed');
                applyCollapsed(nextState, true);
                if (panelId) {
                    if (nextState) collapsedSet.add(panelId);
                    else collapsedSet.delete(panelId);
                    saveCollapsed();
                }
            };

            controls.addEventListener('click', event => {
                const btn = event.target.closest('button');
                if (!btn) return;
                event.stopPropagation();

                if (btn.dataset.move === 'up' && panel.previousElementSibling) {
                    panel.previousElementSibling.before(panel);
                    saveOrder();
                } else if (btn.dataset.move === 'down' && panel.nextElementSibling) {
                    panel.nextElementSibling.after(panel);
                    saveOrder();
                }
            });
        }

        let pointer = null;
        let startY = 0;
        let dragging = false;
        let dropTarget = null;
        let dropAfter = false;

        function clearDropMarker() {
            dropTarget?.removeAttribute('data-editor-drop');
            dropTarget = null;
        }

        header.addEventListener('pointerdown', event => {
            if (event.button !== 0 || event.target.closest('button, a, input, select')) return;
            pointer = event.pointerId;
            startY = event.clientY;
            header.setPointerCapture(pointer);
        });

        header.addEventListener('pointermove', event => {
            if (pointer !== event.pointerId) return;
            const distance = event.clientY - startY;
            if (!dragging && Math.abs(distance) < 6) return;
            dragging = true;
            panel.classList.add('editor-panel-dragging');
            clearDropMarker();

            const siblings = [...sidebar.children];
            const index = siblings.indexOf(panel);
            dropAfter = distance > 0;
            dropTarget = dropAfter
                ? siblings.slice(index + 1).filter(item => event.clientY >= item.getBoundingClientRect().top).at(-1)
                : siblings.slice(0, index).find(item => event.clientY <= item.getBoundingClientRect().bottom);
            if (dropTarget) dropTarget.dataset.editorDrop = dropAfter ? 'after' : 'before';
        });

        function stop(event) {
            if (pointer !== event.pointerId) return;
            pointer = null;
            const wasDragging = dragging;
            const target = dropTarget;
            clearDropMarker();
            panel.classList.remove('editor-panel-dragging');
            dragging = false;

            if (event.type === 'pointerup' && !wasDragging && !event.target.closest('button, a, input, select')) {
                panel._toggleCollapse?.();
                return;
            }
            if (event.type !== 'pointerup' || !target) return;
            if (dropAfter) target.after(panel);
            else target.before(panel);
            saveOrder();
        }

        header.addEventListener('pointerup', stop);
        header.addEventListener('pointercancel', stop);
        header.addEventListener('lostpointercapture', stop);
        header.addEventListener('keydown', event => {
            if (!event.altKey || !['ArrowUp', 'ArrowDown'].includes(event.key)) return;
            event.preventDefault();
            const sibling = event.key === 'ArrowUp' ? panel.previousElementSibling : panel.nextElementSibling;
            if (!sibling) return;
            if (event.key === 'ArrowUp') sibling.before(panel);
            else sibling.after(panel);
            header.focus();
            saveOrder();
        });
    });

    syncMoveButtons();
});