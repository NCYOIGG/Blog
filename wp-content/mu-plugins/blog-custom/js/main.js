// 原生邮件链接在无脚本或剪贴板不可用时仍可使用。
(() => {
    const copy = document.querySelector('[data-copy]');
    const toast = document.querySelector('.blog-toast');
    if (!copy || !toast) return;
    let timer;
    copy.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(copy.dataset.copy);
            toast.textContent = '邮箱地址已复制';
        } catch {
            const range = document.createRange();
            range.selectNodeContents(copy.previousElementSibling.lastChild);
            const selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(range);
            toast.textContent = '已选中邮箱地址，请手动复制';
        }
        clearTimeout(timer);
        timer = setTimeout(() => { toast.textContent = ''; }, 2400);
    });
})();
