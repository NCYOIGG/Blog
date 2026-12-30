// 可见页面共用服务端的同步时间，切回标签时立即检查，避免后台重复请求。
(() => {
    const section = document.querySelector('[data-projects]');
    if (!section) return;
    const list = section.querySelector('.portfolio-list');
    const notice = section.querySelector('.portfolio-notice');
    const count = section.querySelector('.portfolio-count');
    const sync = section.querySelector('.portfolio-sync');
    const clock = new Intl.DateTimeFormat('zh-CN', {
        timeZone: 'Asia/Shanghai', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'
    });
    let version = section.dataset.version;
    let timer;
    let pending = false;

    function schedule(seconds) {
        clearTimeout(timer);
        if (!document.hidden) timer = setTimeout(refresh, seconds * 1000);
    }

    async function refresh() {
        if (document.hidden || pending) return;
        pending = true;
        let retry = 60;
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 20000);
        try {
            const url = new URL(section.dataset.projects);
            url.searchParams.set('view', section.dataset.view);
            url.searchParams.set('version', version);
            const response = await fetch(url, { cache: 'no-store', credentials: 'omit', signal: controller.signal });
            if (!response.ok) throw new Error();
            const data = await response.json();
            if (data.version !== version) {
                // 同源接口仅返回经过 WordPress 转义的项目行，恢复键盘用户原先选中的仓库。
                const focused = list.contains(document.activeElement) ? document.activeElement.href : null;
                list.innerHTML = data.html;
                if (focused) {
                    const match = [...list.querySelectorAll('a')].find(link => link.href === focused);
                    match?.focus({ preventScroll: true });
                }
                version = data.version;
            }
            if (count) count.textContent = data.count + ' 个仓库';
            if (sync) sync.textContent = '上次同步 ' + clock.format(data.synced * 1000) + ' · 北京时间';
            notice.textContent = data.stale ? '同步暂时失败，正在显示上次的项目记录。'
                : data.count ? '' : '暂时没有公开仓库。';
            retry = data.retry;
        } catch {
            notice.textContent = version ? '同步暂时失败，正在显示上次的项目记录。' : '暂时无法同步，请稍后重试或前往 GitHub 查看。';
        } finally {
            clearTimeout(timeout);
            pending = false;
            schedule(retry);
        }
    }
    document.addEventListener('visibilitychange', () => schedule(0));
    window.addEventListener('pageshow', event => {
        if (event.persisted) schedule(0);
    });
    schedule(Number(section.dataset.retry));
})();
