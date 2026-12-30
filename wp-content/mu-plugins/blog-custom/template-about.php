<?php
/** Template Name: About */
defined('ABSPATH') || exit;
?>
<section class="about-section" id="about" aria-labelledby="about-title">
    <div class="about-container">
        <header class="about-header">
            <div class="section-header-content">
                <?php if ($preview) : ?>
                    <h2 class="section-title" id="about-title">ABOUT</h2>
                <?php else : ?>
                    <h1 class="section-title" id="about-title">ABOUT</h1>
                <?php endif; ?>
                <p class="section-subtitle">关于我</p>
            </div>
            <?php if ($preview) : ?>
                <a class="view-more-btn" href="<?php echo esc_url(home_url('/?section=about')); ?>" aria-label="更多关于我的信息">VIEW MORE <span aria-hidden="true">→</span></a>
            <?php endif; ?>
        </header>
        <div class="about-profile">
            <img src="<?php echo esc_url($avatar); ?>" loading="lazy" width="168" height="168" alt="NCYOIGG 的头像">
            <div>
                <?php if ($preview) : ?>
                    <h3>Hi, I'm NCYOIGG.</h3>
                <?php else : ?>
                    <h2>Hi, I'm NCYOIGG.</h2>
                <?php endif; ?>
                <p>我是一名全栈开发者，喜欢用 Java 做后端，用 Vue 搭界面。这里记录我在项目中遇到的问题、试过的方案和最后的选择。</p>
                <?php if (!$preview) : ?>
                    <p>这个博客也是我的一个项目。我把页面、导航和交互放在 WordPress 自定义插件里，保留了自己喜欢的工业风格。你可以查看<a href="<?php echo esc_url(BLOG_CUSTOM_GITHUB_URL . '/Blog'); ?>">博客源码</a>，或浏览<a href="<?php echo esc_url(home_url('/?section=projects')); ?>">其他项目</a>。</p>
                <?php endif; ?>
                <ul class="tech-list" aria-label="常用技术">
                    <?php foreach (array('Java', 'Spring Boot', 'Vue 3', 'Python', 'PHP', 'HTML5') as $tech) : ?>
                        <li><?php echo esc_html($tech); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php blog_custom_github_panel(); ?>
    </div>
</section>
