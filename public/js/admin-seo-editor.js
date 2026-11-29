document.querySelectorAll('[data-seo-editor]').forEach(editor => {
    const form = editor.closest('form');
    const field = name => form.elements.namedItem(name)?.value.trim() || '';
    const show = (container, selector, text) => {
        container.querySelector(selector).textContent = text;
    };

    const imageUrl = value => {
        try {
            const url = new URL(value, editor.dataset.siteRoot.replace(/\/$/, '') + '/');
            return ['http:', 'https:'].includes(url.protocol) ? url.href : editor.dataset.defaultImage;
        } catch {
            return editor.dataset.defaultImage;
        }
    };

    const updatePreview = () => {
        const slug = field('slug') || field('title').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        const base = editor.dataset.baseUrl.replace(/\/$/, '');
        const pageUrl = field('canonical_url') || editor.dataset.publishedUrl || base + (slug ? '/' + slug : '/');
        const title = field('meta_title') || field('title') || editor.dataset.site;
        const description = field('meta_description') || field('short_description');
        show(editor, '[data-search-url]', pageUrl);
        show(editor, '[data-search-title]', title);
        show(editor, '[data-search-description]', description || 'Add a meta description to preview it here.');

        const socialTitle = field('og_title') || title;
        const socialDescription = field('og_description') || description;
        const socialImage = field('og_image') || editor.dataset.defaultImage;

        const social = editor.querySelector('[data-share-section]');
        show(social, '[data-share-url]', pageUrl);
        show(social, '[data-share-title]', socialTitle);
        show(social, '[data-share-description]', socialDescription);
        const image = social.querySelector('[data-share-image]');
        const src = imageUrl(socialImage);
        if (image.getAttribute('src') !== src) image.src = src;
    };

    form.addEventListener('input', updatePreview);
    form.addEventListener('change', updatePreview);
    updatePreview();
});
