<?php
/**
 * Template Name: Blog
 * 由插件选择视图，首页和独立页使用同一份内容及导航。
 */
defined('ABSPATH') || exit;
$preview = $blog_view === 'main';
$labels = array('home' => '首页', 'articles' => '文章', 'projects' => '项目', 'about' => '关于', 'contact' => '联系');
$active = $preview ? 'home' : (in_array($blog_view, array('single', 'archive'), true) ? 'articles' : $blog_view);
$title = $blog_view === 'single' ? get_the_title() : ($labels[$active] ?? '页面不存在');
if ($blog_view === 'archive') {
    if (is_author()) {
        $title = get_queried_object()->display_name . ' 的文章';
    } elseif (is_category() || is_tag()) {
        $title = (is_tag() ? '标签 · ' : '分类 · ') . single_term_title('', false);
    } else {
        $title = is_search() ? '文章搜索' : wp_strip_all_tags(get_the_archive_title());
    }
}
$avatar = BLOG_CUSTOM_URL . '/static/images/avatar.webp';
$email = 'ncyoigg@qq.com';
$bilibili = 'https://space.bilibili.com/183373315';
$sections = $preview ? array('articles', 'projects', 'about', 'contact') : array($active);
remove_action('wp_head', '_wp_render_title_tag', 1);
if (!$preview && $blog_view !== 'single') {
    remove_action('wp_head', 'rel_canonical');
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc_html($preview ? 'NCYOIGG · 开发笔记与项目实践' : $title . ' · NCYOIGG'); ?></title>
    <script>
        // 首帧应用偏好，避免深色模式下切换页面闪白。
        document.documentElement.classList.add('js');
        try {
            const mode = localStorage.getItem('darkMode') || 'system';
            document.documentElement.classList.toggle('dark-mode', mode === 'on' || (mode === 'system' && matchMedia('(prefers-color-scheme: dark)').matches));
        } catch (error) {}
    </script>
    <?php wp_head(); ?>
</head>
<body <?php body_class('blog-site view-' . $blog_view); ?> id="top">
    <?php wp_body_open(); ?>
    <?php if ($preview) : ?>
        <div class="blog-loading" aria-hidden="true">
            <div class="loading-screen" id="loadingScreen">
                <div class="loading-slogan">OVER THE FRONTIER/INTO THE FRONT</div>
                <div class="progress-bar" id="progressBar"></div>
                <div class="progress-text" id="progressText">0%</div>
            </div>
            <div class="wipe-mask" id="wipeMask"></div>
        </div>
    <?php endif; ?>
    <a class="skip-link" href="#content">跳至正文</a>
    <?php require __DIR__ . '/partials/navigation.php'; ?>
    <main id="content" tabindex="-1">
        <?php if ($preview) : ?>
            <section class="main-banner" id="home" aria-label="首页">
                <div class="banner-copy">
                    <p class="main-banner-tag">PERSONAL BLOG</p>
                    <h1 aria-label="NCYOIGG"><span>NCY</span>OIGG</h1>
                    <p class="main-banner-description">从后端服务到交互界面，<br>记录我的开发笔记与项目实践。</p>
                    <a href="#articles" class="banner-link">阅读文章 <span aria-hidden="true">↓</span></a>
                </div>
                <div class="banner-index" aria-hidden="true">01 <i></i> 05</div>
            </section>
        <?php endif; ?>
        <?php if ($blog_view === 'missing') : ?>
            <section class="missing-section">
                <h1 class="section-title">404</h1>
                <p>找不到这个页面，<a href="<?php echo esc_url(home_url('/')); ?>">返回首页</a>。</p>
            </section>
        <?php else : ?>
            <?php foreach ($sections as $section) {
                require __DIR__ . '/template-' . $section . '.php';
            } ?>
        <?php endif; ?>
    </main>
    <footer class="footer-section">
        <div class="footer-content">
            <a class="footer-logo" href="<?php echo esc_url(home_url('/')); ?>">NCYOIGG</a>
            <span>© <?php echo esc_html(wp_date('Y')); ?> · WordPress</span>
            <a href="#top">返回顶部 ↑</a>
        </div>
    </footer>
    <div class="blog-toast" role="status"></div>
    <?php wp_footer(); ?>
</body>
</html>
