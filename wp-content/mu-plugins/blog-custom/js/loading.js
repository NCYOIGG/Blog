// 首页沿用原有的会话标记，刷新或从文章返回时不重复等待。
(() => {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    try {
        if (sessionStorage.getItem('blog_loading_shown')) return;
        sessionStorage.setItem('blog_loading_shown', 'true');
    } catch {
        // 浏览器禁用会话存储时仍允许直接阅读。
        return;
    }

    const root = document.documentElement;
    root.classList.add('blog-loading-active');

    function start() {
        const overlay = document.querySelector('.blog-loading');
        const finish = () => root.classList.remove('blog-loading-active');
        if (!overlay) return finish();
        const screen = overlay.querySelector('.loading-screen');
        const label = overlay.querySelector('.progress-text');
        const mask = overlay.querySelector('.wipe-mask');
        const startTime = performance.now();
        const ease = t => t < .5 ? 4 * t ** 3 : 1 - 4 * (1 - t) ** 3;

        // 进度条 3 秒、满格停留 0.5 秒、横向擦屏 1 秒、淡出 1.2 秒。
        function frame(now) {
            const elapsed = Math.max(0, now - startTime);
            if (elapsed < 3500) {
                const percent = Math.min(elapsed / 3000, 1) * 100;
                screen.style.setProperty('--progress', percent + '%');
                label.textContent = Math.round(percent) + '%';
            } else if (elapsed < 4500) {
                overlay.classList.add('wiping');
                mask.style.transform = 'scaleX(' + ease((elapsed - 3500) / 1000) + ')';
            } else if (elapsed < 5700) {
                screen.hidden = true;
                mask.style.transform = 'scaleX(1)';
                mask.style.opacity = 1 - ease((elapsed - 4500) / 1200);
            } else {
                finish();
                return;
            }
            requestAnimationFrame(frame);
        }
        window.addEventListener('pagehide', finish, { once: true });
        requestAnimationFrame(frame);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }
})();
