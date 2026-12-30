<?php
defined('ABSPATH') || exit;
$symbols = array(
    'home' => 'M3 10 12 3l9 7v11h-6v-7H9v7H3Z',
    'articles' => 'M5 3h10l4 4v14H5z M14 3v5h5 M9 12h6m-6 4h6',
    'projects' => 'M3 4h18v13H3z M8 21h8m-4-4v4',
    'about' => 'M16 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0 M4 21a8 7 0 0 1 16 0',
    'contact' => 'M3 5h18v14H3z M3 6l9 7 9-7',
);
?>
<header class="side-nav">
    <a class="side-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="NCYOIGG 首页">
        <img width="46" height="46" src="<?php echo esc_url($avatar); ?>" alt="">
        <span>NCYOIGG</span>
    </a>
    <button class="menu-toggle" type="button" aria-controls="navMenu" aria-expanded="false" aria-label="展开导航">
        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 7h18M3 17h18"/></svg>
    </button>
    <nav id="navMenu" aria-label="站点导航">
        <?php foreach ($labels as $key => $label) :
            $href = $preview ? '#' . $key : home_url($key === 'home' ? '/' : '/?section=' . $key);
            ?>
            <a class="nav-item" href="<?php echo esc_url($href); ?>" data-section="<?php echo esc_attr($key); ?>"
                <?php if ($key === $active) echo $preview ? 'aria-current="location"' : 'aria-current="page"'; ?>>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr($symbols[$key]); ?>"/></svg>
                <span><?php echo esc_html($label); ?></span>
            </a>
        <?php endforeach; ?>
        <div class="nav-tools">
            <a class="nav-item" href="<?php echo esc_url(BLOG_CUSTOM_GITHUB_URL); ?>" target="_blank" rel="noopener noreferrer">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 22v-3c-3 .8-4 .1-5-2l-1-1m12 6v-4c0-1-.4-1.6-1-2 4-.6 7-2 7-7 0-1.4-.5-2.7-1.5-3.8.2-1 .2-2-.5-3.2-1.5 0-3 .8-4 1.5a13 13 0 0 0-6 0C8 2.8 6.5 2 5 2c-.7 1.2-.7 2.2-.5 3.2C3.5 6.3 3 7.6 3 9c0 5 3 6.4 7 7-.6.4-1 1-1 2v1"/></svg>
                <span>GitHub</span>
            </a>
            <button class="nav-item theme-switch" type="button" title="切换主题">
                <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 1 0 18Z" fill="currentColor"/></svg>
                <span>跟随系统</span>
            </button>
        </div>
    </nav>
    <button class="nav-toggle-btn" type="button" aria-controls="navMenu" aria-expanded="false" aria-label="展开侧栏">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
    </button>
</header>
