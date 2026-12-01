/* Compact the sticky header without changing its position or intercepting scrolling. */
document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('.header');
    if (!header) return;
    const root = document.documentElement;
    // Separate entry/exit thresholds prevent flicker as the header changes height.
    const compactAt = 144;
    const expandAt = 48;
    let compact = false;
    let scheduled = false;
    function update() {
        scheduled = false;
        const y = Math.max(0, window.scrollY);
        const next = compact ? y > expandAt : y >= compactAt;
        if (next === compact) return;
        compact = next;
        header.classList.toggle('is-compact', compact);
        root.classList.toggle('md-header-compact', compact);
    }
    function schedule() {
        if (scheduled) return;
        scheduled = true;
        requestAnimationFrame(update);
    }
    update();
    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule, { passive: true });
    window.addEventListener('pageshow', schedule);
});
