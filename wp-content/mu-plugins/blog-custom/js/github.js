// 不等待 GitHub 响应即可阅读正文，接口失败时仍可前往个人主页。
(() => {
    const panel = document.querySelector('[data-calendar]');
    if (!panel) return;
    const summary = panel.querySelector('.github-summary');
    const grid = panel.querySelector('.github-grid');
    const scroll = panel.querySelector('.github-scroll');
    const caption = panel.querySelector('.github-caption');
    const output = caption.querySelector('output');

    function draw({ days, updated }) {
        if (!days?.length) throw new Error();
        const start = new Date(days[0][0]).getUTCDay();
        const columns = Math.ceil((days.length + start) / 7);
        grid.style.setProperty('--weeks', columns);
        const cells = [];
        let active = days.length - 1;
        // 共用同一组日期按钮，宽度变化时只重新排列，不重建焦点。
        function positionCell(element, week, row) {
            element.style.setProperty('--column', week + 1);
            element.style.setProperty('--row', row);
            for (const [size, width] of [['small', 27], ['mini', 18]]) {
                const column = week % width;
                element.style.setProperty('--' + size + '-column', column + 1);
                element.style.setProperty('--' + size + '-row', row + 8 * Math.floor(week / width));
            }
        }
        let lastMonth = -4;
        let total = 0;
        let busy = 0;
        days.forEach(([date, count, level], index) => {
            const position = start + index;
            const week = Math.floor(position / 7);
            if (date.endsWith('-01') && week - lastMonth > 2 && columns - week > 1) {
                const month = document.createElement('span');
                month.textContent = Number(date.slice(5, 7)) + '月';
                positionCell(month, week, 1);
                grid.append(month);
                lastMonth = week;
            }
            total += count;
            if (count) busy++;
            const cell = document.createElement('button');
            cell.type = 'button';
            cell.dataset.level = level;
            positionCell(cell, week, position % 7 + 2);
            cell.tabIndex = index === active ? 0 : -1;
            const label = date + ' · ' + count + ' 次贡献';
            cell.setAttribute('aria-label', label);
            const show = () => { output.textContent = label; };
            cell.addEventListener('pointerenter', show);
            cell.addEventListener('click', show);
            cell.addEventListener('focus', () => {
                cells[active].tabIndex = -1;
                active = index;
                cell.tabIndex = 0;
                show();
            });
            cells.push(cell);
            grid.append(cell);
        });
        grid.addEventListener('keydown', (event) => {
            const step = { ArrowRight: 7, ArrowLeft: -7, ArrowUp: -1, ArrowDown: 1, Home: -active, End: days.length - active - 1 }[event.key];
            if (typeof step !== 'number') return;
            event.preventDefault();
            cells[Math.max(0, Math.min(active + step, cells.length - 1))].focus();
        });
        summary.textContent = '过去一年 ' + total + ' 次贡献 · ' + busy + ' 个活跃日';
        output.textContent = '更新于 ' + updated;
        scroll.hidden = caption.hidden = false;
    }
    fetch(panel.dataset.calendar, { credentials: 'omit' })
        .then(response => response.json())
        .then(draw)
        .catch(() => { summary.textContent = '暂时无法加载贡献记录，请前往 GitHub 查看。'; });
})();
