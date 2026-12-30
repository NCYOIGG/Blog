<?php
defined('ABSPATH') || exit;

$portfolio_preview = $blog_view === 'main';
// 有快照时先显示项目，然后在后台核对是否有新推送。首页始终不等待外部请求。
$snapshot = blog_custom_project_snapshot(false);
if (!$portfolio_preview && !$snapshot) {
    $snapshot = blog_custom_project_snapshot();
}
$has_snapshot = isset($snapshot['items']);
$count = $has_snapshot ? count($snapshot['items']) : 0;
?>
<section class="projects-section" id="projects" aria-labelledby="projects-title"
         data-projects="<?php echo esc_url(rest_url('blog/v1/projects')); ?>"
         data-view="<?php echo $portfolio_preview ? 'preview' : 'all'; ?>"
         data-version="<?php echo esc_attr($snapshot['version'] ?? ''); ?>"
         data-retry="<?php echo max(0, ($snapshot['next'] ?? 0) - time()); ?>">
    <div class="projects-container">
        <header class="projects-header">
            <div class="section-header-content">
                <?php if ($portfolio_preview) : ?>
                    <h2 class="section-title" id="projects-title">PROJECTS</h2>
                <?php else : ?>
                    <h1 class="section-title" id="projects-title">PROJECTS</h1>
                <?php endif; ?>
                <p class="section-subtitle"><?php echo $portfolio_preview ? '最近更新' : '公开仓库 · 按最近推送时间排序'; ?></p>
            </div>
            <?php if ($portfolio_preview) : ?>
                <a href="<?php echo esc_url(home_url('/?section=projects')); ?>" class="view-more-btn" aria-label="查看全部项目">
                    VIEW ALL
                    <svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"/>
                    </svg>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url(BLOG_CUSTOM_GITHUB_URL . '?tab=repositories'); ?>" target="_blank" rel="noopener noreferrer" class="view-more-btn" aria-label="在 GitHub 查看全部公开仓库">
                    GITHUB
                    <svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 19 19 5M5 5h14v14"/>
                    </svg>
                </a>
            <?php endif; ?>
        </header>
        <?php if (!$portfolio_preview) : ?>
            <div class="portfolio-meta">
                <span class="portfolio-count"><?php echo $has_snapshot ? esc_html($count . ' 个仓库') : ''; ?></span>
                <span class="portfolio-sync"><?php if ($has_snapshot) echo esc_html('上次同步 ' . wp_date('H:i:s', $snapshot['synced'], new DateTimeZone('Asia/Shanghai')) . ' · 北京时间'); ?></span>
            </div>
        <?php endif; ?>
        <p class="portfolio-notice" role="status"><?php
            if (!empty($snapshot['stale'])) {
                echo $has_snapshot ? '同步暂时失败，正在显示上次的项目记录。' : '暂时无法同步，请稍后重试或前往 GitHub 查看。';
            } elseif (!$has_snapshot) {
                echo '正在读取 GitHub 公开仓库…';
            } elseif (!$count) {
                echo '暂时没有公开仓库。';
            }
        ?></p>
        <ol class="portfolio-list<?php echo $portfolio_preview ? '' : ' portfolio-timeline'; ?>">
            <?php if ($has_snapshot) blog_custom_project_rows($snapshot['items'], $portfolio_preview); ?>
        </ol>
    </div>
</section>
