// public/js/product.js
document.addEventListener('DOMContentLoaded', function() {

    const mainImage = document.getElementById('productMainImage');
    const dialog = document.querySelector('.photo-dialog');
    const preview = dialog.querySelector('img');
    const thumbs = [...document.querySelectorAll('.gallery-thumb')];
    let index = 0;

    function selectPhoto(position) {
        index = (position + thumbs.length) % thumbs.length;
        thumbs.forEach((thumb, i) => thumb.setAttribute('aria-pressed', String(i === index)));
        mainImage.src = thumbs[index].dataset.src;
        if (dialog.open) preview.src = mainImage.src;
    }

    thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => selectPhoto(i)));
    document.querySelector('.photo-stage').addEventListener('click', () => {
        preview.src = mainImage.src;
        dialog.showModal();
    });
    dialog.querySelector('.photo-close').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
    if (thumbs.length > 1) {
        dialog.querySelector('.photo-prev').addEventListener('click', () => selectPhoto(index - 1));
        dialog.querySelector('.photo-next').addEventListener('click', () => selectPhoto(index + 1));
        dialog.addEventListener('keydown', event => {
            if (event.key === 'ArrowLeft') selectPhoto(index - 1);
            if (event.key === 'ArrowRight') selectPhoto(index + 1);
        });
    }

    const description = document.querySelector('.product-description');
    const toggle = document.querySelector('.show-more-description');
    if (description && toggle) {
        const content = description.querySelector('.description-content');
        const label = toggle.querySelector('span');
        const moreLabel = label.textContent;
        let expanded = false;
        let previewHeight, fullHeight, lineHeight;

        function renderDescription() {
            toggle.setAttribute('aria-expanded', String(expanded));
            label.textContent = expanded ? 'აკეცვა' : moreLabel;
            description.style.maxHeight = (expanded ? fullHeight : previewHeight) + 'px';
        }

        function measureDescription() {
            const bounds = content.getBoundingClientRect();
            fullHeight = bounds.height;
            lineHeight = parseFloat(getComputedStyle(description).lineHeight);
            previewHeight = 7 * lineHeight;
            toggle.hidden = fullHeight <= previewHeight + 1;
            if (!toggle.hidden) {
                // Headings and paragraph margins can put the cutoff inside a line.
                const range = document.createRange();
                range.selectNodeContents(content);
                for (const rect of range.getClientRects()) {
                    const cut = bounds.top + previewHeight;
                    if (rect.height <= 1.5 * lineHeight && rect.top < cut && rect.bottom > cut) {
                        previewHeight = rect.top - bounds.top;
                    }
                }
            }
            renderDescription();
        }

        toggle.addEventListener('click', () => {
            const fold = description.getBoundingClientRect().top + previewHeight;
            expanded = !expanded;
            renderDescription();

            // Keep the last two preview lines in view without following the moving button.
            const header = document.querySelector('.header').getBoundingClientRect().bottom;
            const bottom = document.querySelector('.cookie-banner.show')?.getBoundingClientRect().top ?? window.innerHeight;
            const readingStart = header + 2 * lineHeight;
            const spaceNeeded = fullHeight - previewHeight + toggle.offsetHeight + 16;
            const target = expanded
                ? Math.max(readingStart, Math.min(fold, bottom - spaceNeeded))
                : Math.max(readingStart, fold);
            if (Math.abs(fold - target) > 1) {
                window.scrollBy({
                    top: fold - target,
                    behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'
                });
            }
        });
        new ResizeObserver(measureDescription).observe(content);
        measureDescription();
    }

    // ბმულის კოპირების ფუნქციონალი
    const copyLinkButton = document.querySelector('.copy-link');
    
    if (copyLinkButton) {
        copyLinkButton.addEventListener('click', function() {
            const url = this.getAttribute('data-url');
            
            // ბმულის კოპირება
            navigator.clipboard.writeText(url).then(function() {
                // დროებითი ტექსტის ჩვენება კოპირების შემდეგ
                const originalTitle = copyLinkButton.getAttribute('title');
                copyLinkButton.setAttribute('title', 'დაკოპირებულია!');
                copyLinkButton.classList.add('copied');
                
                // ღილაკის იკონის ცვლილება
                const icon = copyLinkButton.querySelector('i');
                icon.classList.remove('fa-link');
                icon.classList.add('fa-check');
                
                // 2 წამის შემდეგ დაბრუნება საწყის მდგომარეობაში
                setTimeout(function() {
                    copyLinkButton.setAttribute('title', originalTitle);
                    copyLinkButton.classList.remove('copied');
                    icon.classList.remove('fa-check');
                    icon.classList.add('fa-link');
                }, 2000);
            }).catch(function() {
                console.error('ბმულის კოპირება ვერ მოხერხდა');
            });
        });
    }
    
});
