<?php
defined('ABSPATH') || exit;

// 首页只展示前三项。摘要和图稿随站点发布，浏览项目无需调用 GitHub 接口。
$portfolio_preview = $blog_view === 'main';
$portfolio_items = array(
    'safety-platform' => array(
        'title' => 'BuildSafe',
        'summary' => '从建筑工地视频中识别安全帽佩戴情况和烟火隐患，记录告警与人工复核结果。',
        'stack' => 'Java / Spring Cloud / ONNX',
        'drawing' => 'M44 60h72v8H44z M50 60v-5a30 30 0 0 1 24-30 M110 60v-5a30 30 0 0 0-24-30 M74 44V21h12v23 M57 56a24 24 0 0 1 9-18 M103 56a24 24 0 0 0-9-18',
        'accent' => 'M28 29V12h17 M115 12h17v17 M28 61v17h17 M115 78h17V61 M16 50h128',
    ),
    'Smart_Energy' => array(
        'title' => 'Smart Energy',
        'summary' => '按校园楼宇和设备采集用能数据，统计能耗变化，并对异常用量发出告警。',
        'stack' => 'Java / Spring Boot / MySQL',
        'drawing' => 'M20 74h120 M31 74V42h16 M48 74V28l28-15 21 11v4 M75 13v16 M103 38h24v36 M56 36v6m0 5v6m0 5v6 M65 31v6m0 5v6 M111 45v6m0 5v6 M119 45v6m0 5v6',
        'accent' => 'M93 25 71 53h13l-5 19 23-30H88z',
    ),
    'Blog' => array(
        'title' => 'NCYOIGG Blog',
        'summary' => '你正在浏览的博客。通过 WordPress 自定义插件组织页面模板、导航和明暗主题。',
        'stack' => 'WordPress / PHP / JavaScript',
        'drawing' => 'M27 13h106v64H27z M27 26h106 M35 20h3m4 0h3m4 0h3 M42 26v51 M34 36h2m-2 8h2m-2 8h2 M55 63h45',
        'accent' => 'M57 54 70 37 M68 54l13-17 M79 54l13-17 M108 55h13',
    ),
    'Postop-Mgmt-System' => array(
        'title' => '术后康复管理',
        'summary' => '结合知识图谱和检索增强生成，探索术后问答、康复计划与风险评估。',
        'stack' => 'Python / FastAPI / Neo4j',
        'drawing' => 'M32 21h96v54H32z M44 14h72v7 M42 31h18 M100 65h18 M80 15v-6',
        'accent' => 'M19 49h40l7-11 8 22 10-32 8 24 6-8 5 5h38',
    ),
    'video-management' => array(
        'title' => '影视管理前端',
        'summary' => '在同一个后台管理影视资料、用户评论与收藏，并用图表查看播放数据。',
        'stack' => 'Vue 3 / Vite / ECharts',
        'drawing' => 'M31 14h98v62H31z M45 14v62m70-62v62 M36 24h4m-4 14h4m-4 14h4m-4 14h4 M120 24h4m-4 14h4m-4 14h4m-4 14h4',
        'accent' => 'M69 28v34l28-17z',
    ),
    'Python_Final_Project' => array(
        'title' => '学生选课系统',
        'summary' => '浏览课程、查询剩余名额和管理选课记录。提交前校验课程容量和重复选课。',
        'stack' => 'Python / Django / Bootstrap',
        'drawing' => 'M25 35 80 13l55 22-55 22z M46 44v19q34 19 68 0V44 M46 55q34 19 68 0',
        'accent' => 'M79 35h3l43 12v18 M122 73l3-8 3 8z',
    ),
);
if ($portfolio_preview) {
    $portfolio_items = array_slice($portfolio_items, 0, 3);
}
?>
<section class="projects-section" id="projects" aria-labelledby="projects-title">
    <div class="projects-container">
        <header class="projects-header">
            <div class="section-header-content">
                <?php if ($portfolio_preview) : ?>
                    <h2 class="section-title" id="projects-title">PROJECTS</h2>
                <?php else : ?>
                    <h1 class="section-title" id="projects-title">PROJECTS</h1>
                <?php endif; ?>
                <p class="section-subtitle"><?php echo $portfolio_preview ? '精选项目' : '个人项目与开源实践'; ?></p>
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
        <ul class="portfolio-list">
            <?php foreach ($portfolio_items as $repo => $item) : ?>
                <li>
                    <a class="portfolio-link" href="<?php echo esc_url(BLOG_CUSTOM_GITHUB_URL . '/' . $repo); ?>" target="_blank" rel="noopener noreferrer">
                        <div class="portfolio-drawing" aria-hidden="true">
                            <svg viewBox="0 0 160 90" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                                <path d="<?php echo esc_attr($item['drawing']); ?>"/>
                                <path stroke="var(--color-accent)" stroke-width="3" d="<?php echo esc_attr($item['accent']); ?>"/>
                            </svg>
                        </div>
                        <div class="portfolio-copy">
                            <div class="portfolio-heading">
                                <?php if ($portfolio_preview) : ?>
                                    <h3><?php echo esc_html($item['title']); ?></h3>
                                <?php else : ?>
                                    <h2><?php echo esc_html($item['title']); ?></h2>
                                <?php endif; ?>
                                <svg aria-hidden="true" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 19 19 5M5 5h14v14"/>
                                </svg>
                            </div>
                            <p><?php echo esc_html($item['summary']); ?></p>
                            <span class="portfolio-stack"><?php echo esc_html($item['stack']); ?></span>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
