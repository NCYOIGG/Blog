<?php
defined('ABSPATH') || exit;
$art = $preview ? require __DIR__ . '/project-art.php' : array();
$heading = $preview ? 'h3' : 'h2';
foreach ($projects as $project) :
    $name = $project['name'];
    $stamp = $project['time'];
    $date = wp_date('Y.m.d', $stamp, $timezone);
    $action = $project['pushed'] ? '推送' : '创建';
    ?>
    <li>
        <a class="portfolio-link" href="<?php echo esc_url(BLOG_CUSTOM_GITHUB_URL . '/' . rawurlencode($name)); ?>" target="_blank" rel="noopener noreferrer">
            <?php if ($preview) :
                list($drawing, $accent) = $art[$name] ?? $art[''];
                ?>
                <div class="portfolio-drawing" aria-hidden="true">
                    <svg viewBox="0 0 160 90" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                        <path d="<?php echo esc_attr($drawing); ?>"/>
                        <path stroke="var(--color-accent)" stroke-width="3" d="<?php echo esc_attr($accent); ?>"/>
                    </svg>
                </div>
            <?php else : ?>
                <time datetime="<?php echo esc_attr(gmdate('c', $stamp)); ?>">
                    <?php echo esc_html($date); ?>
                    <span><?php echo esc_html(wp_date('H:i:s', $stamp, $timezone) . ' ' . $action); ?></span>
                </time>
            <?php endif; ?>
            <div class="portfolio-copy">
                <div class="portfolio-heading">
                    <<?php echo $heading; ?>><?php echo esc_html($name); ?></<?php echo $heading; ?>>
                    <svg aria-hidden="true" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 19 19 5M5 5h14v14"/>
                    </svg>
                </div>
                <?php if ($project['description'] !== '') : ?>
                    <p><?php echo esc_html($project['description']); ?></p>
                <?php endif; ?>
                <div class="portfolio-stack">
                    <?php if ($project['language']) : ?>
                        <span class="portfolio-language" style="--language:<?php echo esc_attr($project['color']); ?>"><?php echo esc_html($project['language']); ?></span>
                    <?php endif; ?>
                    <?php if ($project['stars']) : ?>
                        <span>☆ <?php echo (int) $project['stars']; ?></span>
                    <?php endif; ?>
                    <?php if ($project['fork']) : ?><span>派生仓库</span><?php endif; ?>
                    <?php if ($project['archived']) : ?><span>已归档</span><?php endif; ?>
                    <?php if ($preview) : ?>
                        <time datetime="<?php echo esc_attr(gmdate('c', $stamp)); ?>"><?php echo esc_html($date . ' ' . $action); ?></time>
                    <?php endif; ?>
                </div>
            </div>
        </a>
    </li>
<?php endforeach; ?>
