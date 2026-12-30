<?php
/**
 * 首页最近文章、文章索引和正文共用的阅读区域。
 */
defined('ABSPATH') || exit;


$articles_url = home_url('/?section=articles');
$is_preview = $blog_view === 'main';
?>
<section class="article-section reading-section reading-<?php echo esc_attr($blog_view); ?>" id="articles" aria-labelledby="reading-title">
    <div class="reading-container">
        <?php if ($blog_view === 'single') : ?>
            <?php while (have_posts()) : the_post(); ?>
                <a class="reading-back" href="<?php echo esc_url($articles_url); ?>">← 返回文章列表</a>
                <article class="reading-post">
                    <header class="reading-headline">
                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                        <h1 id="reading-title"><?php echo esc_html(get_the_title() ?: '无标题文章'); ?></h1>
                        <?php $article_tags = get_the_tags(); ?>
                        <?php if ($article_tags) : ?>
                            <ul class="reading-tags" aria-label="文章标签">
                                <?php foreach ($article_tags as $article_tag) : ?>
                                    <li><a href="<?php echo esc_url(get_tag_link($article_tag)); ?>">#<?php echo esc_html($article_tag->name); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </header>
                    <?php if (!post_password_required() && has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', array('class' => 'reading-cover')); ?>
                    <?php endif; ?>
                    <div class="reading-prose">
                        <?php
                        the_content();
                        wp_link_pages(array(
                            'before' => '<nav class="reading-pages" aria-label="正文分页">页码',
                            'after'  => '</nav>',
                        ));
                        ?>
                    </div>
                </article>
                <nav class="reading-adjacent" aria-label="相邻文章">
                    <?php
                    $older = get_previous_post();
                    $newer = get_next_post();
                    if ($older) : ?>
                        <a rel="prev" href="<?php echo esc_url(get_permalink($older)); ?>">
                            <span>← 上一篇</span><?php echo esc_html(get_the_title($older) ?: '无标题文章'); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ($newer) : ?>
                        <a rel="next" href="<?php echo esc_url(get_permalink($newer)); ?>">
                            <span>下一篇 →</span><?php echo esc_html(get_the_title($newer) ?: '无标题文章'); ?>
                        </a>
                    <?php endif; ?>
                    <?php if (!$older && !$newer) : ?>
                        <a href="<?php echo esc_url($articles_url); ?>">← 返回文章列表</a>
                    <?php endif; ?>
                </nav>
            <?php endwhile; ?>
        <?php else : ?>
            <?php
            $archive = $blog_view === 'archive';
            if ($archive) {
                // 保留 WordPress 归档条件及分页，搜索框始终用于搜索全部文章。
                $articles = $GLOBALS['wp_query'];
                $article_page = max(1, (int) get_query_var('paged'));
                $keyword = is_search() ? get_search_query(false) : '';
            } else {
                // 使用独立参数，避免 WordPress 把列表筛选识别为首页分页或全站搜索。
                $keyword = !$is_preview && isset($_GET['q']) && is_string($_GET['q'])
                    ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
                $article_page = !$is_preview && isset($_GET['article_page']) && is_string($_GET['article_page'])
                    ? max(1, (int) $_GET['article_page']) : 1;
                $article_args = array(
                    'post_type'           => 'post',
                    'post_status'         => 'publish',
                    'posts_per_page'      => $is_preview ? 3 : 10,
                    'paged'               => $article_page,
                    'no_found_rows'       => $is_preview,
                    'ignore_sticky_posts' => true,
                    'orderby'             => array('date' => 'DESC', 'ID' => 'DESC'),
                );
                if ($keyword !== '') {
                    $article_args['s'] = $keyword;
                }
                $articles = new WP_Query($article_args);
            }
            $subtitle = $archive ? $title : ($keyword === '' ? '全部文章' : '搜索结果');
            ?>
            <header class="article-section-header">
                <div class="section-header-content">
                    <?php if ($is_preview) : ?>
                        <h2 class="section-title" id="reading-title">ARTICLES</h2>
                        <p class="section-subtitle">近期文章</p>
                    <?php else : ?>
                        <h1 class="section-title" id="reading-title">ARTICLES</h1>
                        <p class="section-subtitle"><?php echo esc_html($subtitle); ?> · <?php echo (int) $articles->found_posts; ?> 篇</p>
                    <?php endif; ?>
                </div>
                <?php if ($is_preview) : ?>
                    <a class="view-more-btn" href="<?php echo esc_url($articles_url); ?>" aria-label="查看全部文章">
                        <span>VIEW ALL</span>
                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                            <path d="M5 12h14M12 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </a>
                <?php else : ?>
                    <form role="search" class="reading-search" action="<?php echo esc_url(home_url('/')); ?>" method="get">
                        <input type="hidden" name="section" value="articles">
                        <input type="search" name="q" aria-label="搜索文章" placeholder="搜索标题或正文" value="<?php echo esc_attr($keyword); ?>" maxlength="120">
                        <button type="submit">搜索</button>
                    </form>
                <?php endif; ?>
            </header>
            <?php if ($archive || $keyword !== '' || $article_page > 1) : ?>
                <div class="reading-filter">
                    <?php if ($keyword !== '') : ?>
                        <span>“<?php echo esc_html($keyword); ?>”</span>
                    <?php endif; ?>
                    <a href="<?php echo esc_url($articles_url); ?>">查看全部文章</a>
                </div>
            <?php endif; ?>
            <div class="reading-index">
                <?php if ($articles->have_posts()) : ?>
                    <?php while ($articles->have_posts()) : $articles->the_post(); ?>
                        <?php $is_locked = post_password_required(); ?>
                        <article class="reading-entry">
                            <a class="reading-link" href="<?php echo esc_url(get_permalink()); ?>">
                                <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                                <div class="reading-summary">
                                    <?php if ($is_preview) : ?>
                                        <h3><?php echo esc_html(get_the_title() ?: '无标题文章'); ?></h3>
                                    <?php else : ?>
                                        <h2><?php echo esc_html(get_the_title() ?: '无标题文章'); ?></h2>
                                    <?php endif; ?>
                                    <?php if ($is_locked) : ?>
                                        <p>输入密码后可阅读</p>
                                    <?php else : ?>
                                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 80, '…')); ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php if (!$is_locked && has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium', array('class' => 'reading-thumb', 'alt' => '')); ?>
                                <?php endif; ?>
                                <span class="reading-arrow" aria-hidden="true"><svg aria-hidden="true" viewBox="0 0 24 24" width="1em" height="1em" stroke="currentColor" stroke-width="2" fill="none"><path d="M5 19 19 5M5 5h14v14"/></svg></span>
                            </a>
                        </article>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <p class="reading-empty">
                        <?php
                        if ($article_page > 1) {
                            echo '这一页没有文章，请返回列表第一页。';
                        } elseif ($keyword !== '') {
                            echo '没有找到相关文章，请换个关键词。';
                        } else {
                            echo '还没有发布文章。';
                        }
                        ?>
                    </p>
                <?php endif; ?>
            </div>
            <?php if (!$is_preview && $articles->max_num_pages > 1) : ?>
                <?php $filtered_url = $keyword !== '' ? add_query_arg('q', rawurlencode($keyword), $articles_url) : $articles_url; ?>
                <nav class="reading-pages" aria-label="文章列表分页">
                    <?php if ($article_page > 1) : ?>
                        <a rel="prev" href="<?php echo esc_url($archive ? get_pagenum_link($article_page - 1) : add_query_arg('article_page', $article_page - 1, $filtered_url)); ?>">← 上一页</a>
                    <?php endif; ?>
                    <span aria-current="page"><?php echo (int) $article_page; ?> / <?php echo (int) $articles->max_num_pages; ?></span>
                    <?php if ($article_page < $articles->max_num_pages) : ?>
                        <a rel="next" href="<?php echo esc_url($archive ? get_pagenum_link($article_page + 1) : add_query_arg('article_page', $article_page + 1, $filtered_url)); ?>">下一页 →</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
