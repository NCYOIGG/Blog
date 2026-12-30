<?php
/** Template Name: Contact */
defined('ABSPATH') || exit;
?>
<section class="contact-section" id="contact" aria-labelledby="contact-title">
    <div class="contact-container">
        <header class="contact-header">
            <div class="section-header-content">
                <?php if ($preview) : ?>
                    <h2 class="section-title" id="contact-title">CONTACT</h2>
                <?php else : ?>
                    <h1 class="section-title" id="contact-title">CONTACT</h1>
                <?php endif; ?>
                <p class="section-subtitle">联系方式</p>
            </div>
            <?php if ($preview) : ?>
                <a class="view-more-btn" href="<?php echo esc_url(home_url('/?section=contact')); ?>" aria-label="打开联系页">VIEW MORE <span aria-hidden="true">→</span></a>
            <?php endif; ?>
        </header>
        <?php if (!$preview) : ?>
            <p class="contact-intro">想聊聊某篇文章，或交流项目中的实现细节？<br>欢迎给我写邮件，也可以去 GitHub 看看我的代码。</p>
        <?php endif; ?>
        <div class="contact-list">
            <div>
                <a href="mailto:<?php echo esc_attr($email); ?>"><span>Email</span><?php echo esc_html($email); ?></a>
                <button type="button" data-copy="<?php echo esc_attr($email); ?>">复制邮箱</button>
            </div>
            <a href="<?php echo esc_url(BLOG_CUSTOM_GITHUB_URL); ?>" target="_blank" rel="noopener noreferrer">
                <span>GitHub</span>NCYOIGG <i aria-hidden="true"><svg aria-hidden="true" viewBox="0 0 24 24" width="1em" height="1em" stroke="currentColor" stroke-width="2" fill="none"><path d="M5 19 19 5M5 5h14v14"/></svg></i>
            </a>
            <a href="<?php echo esc_url($bilibili); ?>" target="_blank" rel="noopener noreferrer">
                <span>Bilibili</span>NCYOIGG <i aria-hidden="true"><svg aria-hidden="true" viewBox="0 0 24 24" width="1em" height="1em" stroke="currentColor" stroke-width="2" fill="none"><path d="M5 19 19 5M5 5h14v14"/></svg></i>
            </a>
        </div>
    </div>
</section>
