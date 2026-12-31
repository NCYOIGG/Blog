<?php
/**
 * Plugin Name: Blog Custom Content
 * Description: 从 Blog 主题迁移的自定义内容，包含页面模板、样式和脚本。
 * Version: 1.3.0
 * Author: NCYOIGG
 */

if (!defined('ABSPATH')) {
    exit;
}

define('BLOG_CUSTOM_VERSION', '1.3.0');
define('BLOG_CUSTOM_DIR', plugin_dir_path(__FILE__) . 'blog-custom');
define('BLOG_CUSTOM_URL', plugin_dir_url(__FILE__) . 'blog-custom');

define('BLOG_CUSTOM_GITHUB_USER', 'NCYOIGG');
define('BLOG_CUSTOM_GITHUB_URL', 'https://github.com/' . BLOG_CUSTOM_GITHUB_USER);
require_once BLOG_CUSTOM_DIR . '/github.php';
require_once BLOG_CUSTOM_DIR . '/projects.php';

// 只统一博主的公开署名，保留其他作者及后台登录名。
add_filter('the_author', function ($name) {
    return strcasecmp((string) get_the_author_meta('user_nicename'), BLOG_CUSTOM_GITHUB_USER) === 0
        ? BLOG_CUSTOM_GITHUB_USER : $name;
});
add_filter('rest_prepare_user', function ($response, $user, $request) {
    if ($request->get_param('context') !== 'edit' && strcasecmp($user->user_nicename, BLOG_CUSTOM_GITHUB_USER) === 0) {
        $data = $response->get_data();
        if (isset($data['name'])) {
            $data['name'] = BLOG_CUSTOM_GITHUB_USER;
            $response->set_data($data);
        }
    }
    return $response;
}, 10, 3);

function blog_custom_get_site_icon_url($size = 512) {
    $available_sizes = array(16, 32, 180, 192, 512);
    $size = (int) $size;

    if (!in_array($size, $available_sizes, true)) {
        $size = 512;
    }

    return BLOG_CUSTOM_URL . '/static/images/site-icons/site-icon-' . $size . '.png';
}

function blog_custom_output_site_icon_links() {
    $icon_16 = esc_url(blog_custom_get_site_icon_url(16));
    $icon_32 = esc_url(blog_custom_get_site_icon_url(32));
    $icon_180 = esc_url(blog_custom_get_site_icon_url(180));
    $icon_192 = esc_url(blog_custom_get_site_icon_url(192));
    $icon_512 = esc_url(blog_custom_get_site_icon_url(512));

    echo '<link rel="icon" href="' . $icon_16 . '" sizes="16x16" type="image/png">' . "\n";
    echo '<link rel="icon" href="' . $icon_32 . '" sizes="32x32" type="image/png">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . $icon_180 . '" sizes="180x180">' . "\n";
    echo '<link rel="icon" href="' . $icon_192 . '" sizes="192x192" type="image/png">' . "\n";
    echo '<link rel="icon" href="' . $icon_512 . '" sizes="512x512" type="image/png">' . "\n";
}

function blog_custom_disable_default_site_icons() {
    remove_action('wp_head', 'wp_site_icon', 99);
    remove_action('admin_head', 'wp_site_icon', 99);
    remove_action('login_head', 'wp_site_icon', 99);
}
add_action('init', 'blog_custom_disable_default_site_icons');

add_action('wp_head', 'blog_custom_output_site_icon_links', 2);
add_action('admin_head', 'blog_custom_output_site_icon_links', 2);
add_action('login_head', 'blog_custom_output_site_icon_links', 2);

function blog_custom_login_branding() {
    $icon_url = esc_url(blog_custom_get_site_icon_url(512));

    echo '<style id="blog-custom-login-branding">'
        . '.login h1 a {'
        . 'background-image: url(' . $icon_url . ');'
        . 'background-position: center;'
        . 'background-size: 104px 104px;'
        . 'height: 112px;'
        . 'width: 100%;'
        . '}'
        . '</style>';
}
add_action('login_head', 'blog_custom_login_branding', 20);

function blog_custom_login_logo_url() {
    return home_url('/');
}
add_filter('login_headerurl', 'blog_custom_login_logo_url');

function blog_custom_login_logo_text() {
    return get_bloginfo('name');
}
add_filter('login_headertext', 'blog_custom_login_logo_text');

function blog_custom_admin_branding() {
    $icon_url = esc_url(blog_custom_get_site_icon_url(32));

    echo '<style id="blog-custom-admin-branding">'
        . '#wpadminbar #wp-admin-bar-wp-logo > .ab-item .ab-icon {'
        . 'width: 20px;'
        . 'height: 32px;'
        . 'margin: 0 6px;'
        . 'background: url(' . $icon_url . ') center / 20px 20px no-repeat;'
        . '}'
        . '#wpadminbar #wp-admin-bar-wp-logo > .ab-item .ab-icon::before {'
        . 'content: none;'
        . '}'
        . '</style>';
}
add_action('admin_head', 'blog_custom_admin_branding', 20);

/**
 * 注册侧边栏
 */
function blog_custom_widgets_init() {
    register_sidebar(array(
        'name'          => __('主页侧边栏', 'blog'),
        'id'            => 'sidebar-primary',
        'description'   => __('主页侧边栏区域', 'blog'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('底部侧边栏', 'blog'),
        'id'            => 'sidebar-footer',
        'description'   => __('底部侧边栏区域', 'blog'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'blog_custom_widgets_init');

// 只为博客模板加载资源。普通 WordPress 页面继续使用自身样式。
function blog_custom_enqueue_assets($view) {
    $styles = array('variables', 'side-nav', 'section', 'footer');
    $scripts = array('main', 'side-nav');
    if ($view === 'main') {
        $styles[] = 'main-banner';
        $styles[] = 'loading';
        // 在首页首帧前判断本次会话是否需要播放加载动画。
        wp_enqueue_script('blog-custom-loading', BLOG_CUSTOM_URL . '/js/loading.js', array(), BLOG_CUSTOM_VERSION, false);
    }
    if (in_array($view, array('main', 'articles', 'single', 'archive'), true)) {
        $styles[] = 'reading';
    }
    if ($view === 'main' || $view === 'projects') {
        $styles[] = 'portfolio';
        $scripts[] = 'portfolio';
    }
    if ($view === 'main' || $view === 'about') {
        $styles[] = 'github';
        $scripts[] = 'github';
    }
    $styles[] = 'responsive';
    foreach ($styles as $key) {
        wp_enqueue_style('blog-custom-' . $key, BLOG_CUSTOM_URL . '/css/' . $key . '.css', array(), BLOG_CUSTOM_VERSION);
    }
    foreach ($scripts as $key) {
        wp_enqueue_script('blog-custom-' . $key, BLOG_CUSTOM_URL . '/js/' . $key . '.js', array(), BLOG_CUSTOM_VERSION, true);
    }
}

/**
 * 自定义摘录长度
 */
function blog_custom_excerpt_length($length) {
    return 80;
}
add_filter('excerpt_length', 'blog_custom_excerpt_length');

/**
 * 自定义摘录更多
 */
function blog_custom_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'blog_custom_excerpt_more');

/**
 * 添加body类
 */
function blog_custom_body_classes($classes) {
    if (is_page_template()) {
        $template = get_page_template_slug();
        $classes[] = 'page-template-' . sanitize_html_class(str_replace('.php', '', $template));
    }
    
    if (is_single()) {
        $format = get_post_format();
        if ($format) {
            $classes[] = 'single-format-' . $format;
        } else {
            $classes[] = 'single-format-standard';
        }
    }
    
    return $classes;
}
add_filter('body_class', 'blog_custom_body_classes');

/**
 * 清理WordPress头部
 */
function blog_custom_cleanup_head() {
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
}
add_action('init', 'blog_custom_cleanup_head');

// 作者归档、文档标题和订阅链接使用同一公开署名，不更改数据库中的用户资料。
add_action('wp', function () {
    if (is_author()) {
        $author = get_queried_object();
        if ($author instanceof WP_User && strcasecmp($author->user_nicename, BLOG_CUSTOM_GITHUB_USER) === 0) {
            $author->display_name = BLOG_CUSTOM_GITHUB_USER;
            add_filter('feed_links_extra_args', function ($args) {
                $args['authortitle'] = '%1$s %2$s ' . BLOG_CUSTOM_GITHUB_USER . ' 的文章订阅';
                return $args;
            });
        }
    }
});

// PHP 内置服务器不会自动补齐后台目录的斜杠，导致菜单相对链接指向站点根目录。
add_action('init', function () {
    if (PHP_SAPI !== 'cli-server' || !is_admin() || !in_array($_SERVER['REQUEST_METHOD'], array('GET', 'HEAD'), true)) {
        return;
    }

    $admin_url = admin_url();
    $path = wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH);
    if ($path !== untrailingslashit(wp_parse_url($admin_url, PHP_URL_PATH))) {
        return;
    }

    $query = wp_unslash($_SERVER['QUERY_STRING'] ?? '');
    if (wp_safe_redirect($admin_url . ($query !== '' ? '?' . $query : ''), 302)) {
        exit;
    }
}, 1);

// PHP 内置服务器会提前解码 PATH_INFO，导致 WordPress 无法从原始地址中分离 index.php。
// 仅在两者编码不一致时，让 WordPress 直接用原始请求路径匹配固定链接。
add_filter('do_parse_request', function ($parse) {
    if (!$parse || PHP_SAPI !== 'cli-server' || empty($_SERVER['PATH_INFO'])) {
        return $parse;
    }

    $path = wp_parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_string($path) && strpos($path, '%') !== false && rawurldecode($path) === $_SERVER['SCRIPT_NAME'] . $_SERVER['PATH_INFO']) {
        unset($_SERVER['PATH_INFO']);
    }
    return $parse;
});

// 复用同一套页面外壳。白名单兼容查询参数、固定链接和旧页面模板。
function blog_custom_template_redirect() {
    if (is_admin() || is_feed() || is_embed() || is_trackback()) {
        return;
    }
    $section = isset($_GET['section']) && is_string($_GET['section']) ? sanitize_key(wp_unslash($_GET['section'])) : '';
    $path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $views = array('articles', 'projects', 'about', 'contact');
    $blog_view = in_array($section, $views, true) ? $section : '';
    if (!$blog_view) {
        foreach ($views as $view) {
            if ($path === $view || is_page($view) || is_page_template("template-$view.php")) {
                $blog_view = $view;
                break;
            }
        }
    }
    if (!$blog_view && $section !== '' && is_front_page()) {
        $blog_view = 'missing';
    }
    // 指定为文章列表的页面会被 WordPress 当作博客索引，此时 is_page() 返回 false。
    if (!$blog_view && is_home() && !is_front_page() && get_queried_object_id() === (int) get_option('page_for_posts')) {
        $blog_view = 'articles';
    }
    if (!$blog_view && (is_author() || is_category() || is_tag() || is_date() || is_search())) {
        $blog_view = 'archive';
    }
    if (!$blog_view && is_singular('post')) {
        $blog_view = 'single';
    }
    if (!$blog_view && ((is_front_page() && !is_paged()) || is_page(array('home', 'main-blog')) || is_page_template(array('template-main.php', 'page-main-blog.php')))) {
        $blog_view = 'main';
    }
    if (!$blog_view) {
        return;
    }

    if ($blog_view === 'missing') {
        status_header(404);
        nocache_headers();
    } elseif (is_404()) {
        status_header(200);
    }
    blog_custom_enqueue_assets($blog_view);
    require BLOG_CUSTOM_DIR . '/template-main.php';
    exit;
}
add_action('template_redirect', 'blog_custom_template_redirect', 1);

/**
 * 注册编辑器样式
 */
function blog_custom_admin_style() {
    add_editor_style(BLOG_CUSTOM_URL . '/css/variables.css');
}
add_action('admin_init', 'blog_custom_admin_style');
