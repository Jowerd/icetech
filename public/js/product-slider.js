// Shared by popular, newest and related products. Touch and keyboard scrolling stay native.
document.querySelectorAll('.product-strip').forEach(section => {
    const track = section.querySelector('.strip-track');
    const controls = section.querySelector('.strip-buttons');
    const [previous, next] = controls.querySelectorAll('button');
    const motion = matchMedia('(prefers-reduced-motion: reduce)');

    function sync() {
        const end = track.scrollWidth - track.clientWidth;
        controls.hidden = end <= 1;
        previous.disabled = track.scrollLeft <= 1;
        next.disabled = track.scrollLeft >= end - 1;
    }

    function advance(direction) {
        const gap = parseFloat(getComputedStyle(track).columnGap);
        track.scrollBy({
            left: direction * (track.clientWidth + gap),
            behavior: motion.matches ? 'instant' : 'smooth'
        });
    }
    previous.addEventListener('click', () => advance(-1));
    next.addEventListener('click', () => advance(1));
    track.addEventListener('scroll', sync, {passive: true});
    new ResizeObserver(sync).observe(track);
    sync();

    let drag = null;
    let moved = false;
    track.addEventListener('dragstart', event => event.preventDefault());
    track.addEventListener('pointerdown', event => {
        moved = false;
        if (event.pointerType !== 'mouse' || event.button !== 0 || controls.hidden || event.target.closest('button')) return;
        drag = {x: event.clientX, left: track.scrollLeft};
    });
    track.addEventListener('pointermove', event => {
        if (!drag || !(event.buttons & 1)) return;
        const distance = drag.x - event.clientX;
        if (!moved && Math.abs(distance) < 6) return;
        if (!moved) {
            moved = true;
            track.setPointerCapture(event.pointerId);
            track.classList.add('is-dragging');
        }
        track.scrollLeft = drag.left + distance;
    });
    function finish() {
        drag = null;
        track.classList.remove('is-dragging');
    }
    track.addEventListener('pointerup', finish);
    track.addEventListener('pointercancel', finish);
    track.addEventListener('lostpointercapture', finish);
    track.addEventListener('pointerleave', () => { if (!moved) finish(); });
    track.addEventListener('click', event => {
        if (moved && event.detail) event.preventDefault();
    }, true);
});
