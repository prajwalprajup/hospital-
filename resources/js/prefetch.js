/**
 * HMS Enterprise Prefetch Engine
 * Implements intent-based preloading for sub-100ms transitions.
 */

const prefetchLink = (url) => {
    if (document.querySelector(`link[rel="prefetch"][href="${url}"]`)) return;
    
    const link = document.createElement('link');
    link.rel = 'prefetch';
    link.href = url;
    document.head.appendChild(link);
};

const initPrefetch = () => {
    // IntersectionObserver to prefetch links as they enter viewport (optional, for high-confidence links)
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const url = entry.target.href;
                if (url && url.startsWith(window.location.origin)) {
                    prefetchLink(url);
                    observer.unobserve(entry.target);
                }
            }
        });
    }, { rootMargin: '50px' });

    // Hover-based prefetching (Intent-based)
    document.addEventListener('mouseover', (e) => {
        const link = e.target.closest('a');
        if (!link || !link.href) return;
        
        // Only prefetch internal links
        if (link.href.startsWith(window.location.origin) && !link.href.includes('#')) {
            // Delay prefetch slightly to ensure intent
            link._prefetchTimer = setTimeout(() => {
                prefetchLink(link.href);
            }, 65);
        }
    });

    document.addEventListener('mouseout', (e) => {
        const link = e.target.closest('a');
        if (link && link._prefetchTimer) {
            clearTimeout(link._prefetchTimer);
        }
    });

    // Observe nav links for viewport prefetching
    document.querySelectorAll('nav a').forEach(link => observer.observe(link));
};

export default initPrefetch;
