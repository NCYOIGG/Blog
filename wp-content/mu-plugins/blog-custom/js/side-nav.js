// 同一组导航兼容首页锚点与独立页面，保留原有的三种主题偏好。
(() => {
    const nav = document.querySelector('.side-nav');
    if (!nav) return;
    const mobile = nav.querySelector('.menu-toggle');
    const rail = nav.querySelector('.nav-toggle-btn');
    const mode = nav.querySelector('.theme-switch');
    const systemTheme = matchMedia('(prefers-color-scheme: dark)');
    const titles = { system: '跟随系统', on: '深色模式', off: '浅色模式' };
    const next = { system: 'on', on: 'off', off: 'system' };
    let theme = 'system';
    try {
        const saved = localStorage.getItem('darkMode');
        if (Object.hasOwn(titles, saved)) theme = saved;
    } catch {}

    function applyTheme() {
        const dark = theme === 'on' || (theme === 'system' && systemTheme.matches);
        document.documentElement.classList.toggle('dark-mode', dark);
        mode.querySelector('span').textContent = titles[theme];
        mode.title = '切换到' + titles[next[theme]];
        mode.setAttribute('aria-label', titles[theme] + '，' + mode.title);
    }
    mode.addEventListener('click', () => {
        theme = next[theme];
        applyTheme();
        try { localStorage.setItem('darkMode', theme); } catch {}
    });
    applyTheme();
    systemTheme.addEventListener('change', applyTheme);

    rail.addEventListener('click', () => {
        const expanded = document.body.classList.toggle('rail-open');
        rail.setAttribute('aria-expanded', String(expanded));
        rail.setAttribute('aria-label', expanded ? '收起侧栏' : '展开侧栏');
    });

    function toggleMenu(show) {
        nav.classList.toggle('is-open', show);
        mobile.setAttribute('aria-expanded', String(show));
        mobile.setAttribute('aria-label', show ? '关闭导航' : '展开导航');
    }
    mobile.addEventListener('click', () => toggleMenu(!nav.classList.contains('is-open')));
    document.addEventListener('click', event => {
        if (!nav.contains(event.target) || event.target.closest('a')) toggleMenu(false);
    });
    document.addEventListener('focusin', event => {
        if (!nav.contains(event.target)) toggleMenu(false);
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && nav.classList.contains('is-open')) {
            toggleMenu(false);
            mobile.focus();
        }
    });
    matchMedia('(max-width: 800px)').addEventListener('change', () => toggleMenu(false));

    if (!document.body.classList.contains('view-main')) return;
    const sections = [...document.querySelectorAll('#content > section[id]')];
    const links = nav.querySelectorAll('[data-section]');
    let current;
    let scheduled = false;
    function updateSection() {
        scheduled = false;
        const end = scrollY + innerHeight >= document.documentElement.scrollHeight - 2;
        const section = end ? sections.at(-1) : sections.filter(node => node.getBoundingClientRect().top <= innerHeight * .36).pop();
        if (!section || current === section.id) return;
        current = section.id;
        links.forEach(link => {
            if (link.dataset.section === current) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    }
    function scheduleUpdate() {
        if (scheduled) return;
        scheduled = true;
        requestAnimationFrame(updateSection);
    }
    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate);
    new ResizeObserver(scheduleUpdate).observe(document.querySelector('#content'));
    updateSection();
})();
