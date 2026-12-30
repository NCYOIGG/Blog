<?php
/**
 * 贡献日历和公开项目共用 GitHub 接口，凭据仅在服务端读取。
 */
defined('ABSPATH') || exit;

function blog_custom_github_query($query, $variables = array()) {
    $token = getenv('BLOG_GITHUB_TOKEN');
    if (!$token) {
        $path = getenv('BLOG_GITHUB_TOKEN_FILE');
        if (!$path && is_file(__DIR__ . '/github.local.php')) {
            $path = require __DIR__ . '/github.local.php';
        }
        if (!$path || !is_readable($path)) {
            return null;
        }
        $text = file_get_contents($path, false, null, 0, 4096);
        if (!preg_match('/\b(?:github_pat_|ghp_)[a-zA-Z0-9_]+\b/', $text, $matches)) {
            return null;
        }
        $token = $matches[0];
    }
    if (!preg_match('/^[a-zA-Z0-9_]+$/D', $token)) {
        return null;
    }

    $url = 'https://api.github.com/graphql';
    $body = wp_json_encode(array(
        'query' => $query,
        'variables' => array('login' => BLOG_CUSTOM_GITHUB_USER) + $variables,
    ));
    $headers = array('Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json');
    if (wp_http_supports(array('ssl' => true))) {
        $response = wp_remote_post($url, array(
            'timeout' => 7, 'redirection' => 0, 'headers' => $headers, 'body' => $body,
        ));
        if (wp_remote_retrieve_response_code($response) !== 200) {
            return null;
        }
        $json = wp_remote_retrieve_body($response);
    } elseif (PHP_OS_FAMILY === 'Windows' && PHP_SAPI === 'cli-server' && function_exists('proc_open')) {
        // Windows 本地预览的 PHP 可能没有 TLS 扩展。通过标准输入传递请求头，凭据不进入命令行。
        $curl = getenv('SystemRoot') . '\System32\curl.exe';
        if (!is_file($curl)) {
            return null;
        }
        $command = array($curl, '-q', '-fs', '--max-time', '7', '-H', '@-', '--data-binary', $body, $url);
        $process = proc_open($command, array(array('pipe', 'r'), array('pipe', 'w'), array('file', 'NUL', 'w')), $pipes);
        if (!is_resource($process)) {
            return null;
        }
        foreach ($headers as $key => $value) {
            fwrite($pipes[0], "$key: $value\n");
        }
        fclose($pipes[0]);
        $json = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        if (proc_close($process) !== 0) {
            return null;
        }
    } else {
        return null;
    }

    $result = json_decode($json, true);
    return empty($result['errors']) ? ($result['data']['user'] ?? null) : null;
}

function blog_custom_fetch_calendar() {
    $user = blog_custom_github_query(
        'query($login:String!){user(login:$login){contributionsCollection{contributionCalendar{weeks{contributionDays{date contributionCount contributionLevel}}}}}}'
    );
    $weeks = $user['contributionsCollection']['contributionCalendar']['weeks'] ?? array();
    $levels = array('NONE', 'FIRST_QUARTILE', 'SECOND_QUARTILE', 'THIRD_QUARTILE', 'FOURTH_QUARTILE');
    $days = array();
    foreach ($weeks as $week) {
        foreach ($week['contributionDays'] as $day) {
            $days[] = array($day['date'], (int) $day['contributionCount'], (int) array_search($day['contributionLevel'], $levels, true));
        }
    }
    return $days ?: null;
}

// 按站点缓存，拉取失败时保留最近一次成功的日历，并限制重试频率。
function blog_custom_calendar_response() {
    $file = get_temp_dir() . 'blog-calendar-' . md5(ABSPATH . BLOG_CUSTOM_GITHUB_USER) . '.json';
    $stream = @fopen($file, 'c+');
    if (!$stream || !flock($stream, LOCK_EX)) {
        return new WP_Error('calendar_offline', '贡献记录暂不可用', array('status' => 503));
    }
    try {
        $cache = json_decode(stream_get_contents($stream), true);
        if (($cache['next'] ?? 0) <= time()) {
            $days = blog_custom_fetch_calendar();
            if ($days) {
                $cache = array('days' => $days, 'updated' => gmdate('Y-m-d'));
            }
            $cache['next'] = time() + ($days ? 6 * HOUR_IN_SECONDS : 10 * MINUTE_IN_SECONDS);
            rewind($stream);
            ftruncate($stream, 0);
            fwrite($stream, wp_json_encode($cache));
        }
        unset($cache['next']);
        return !empty($cache['days']) ? $cache : new WP_Error('calendar_offline', '贡献记录暂不可用', array('status' => 503));
    } finally {
        fclose($stream);
    }
}

add_action('rest_api_init', function () {
    register_rest_route('blog/v1', '/calendar', array(
        'methods' => 'GET',
        'callback' => 'blog_custom_calendar_response',
        'permission_callback' => '__return_true',
    ));
});

function blog_custom_github_panel() {
    ?>
    <section class="github-panel" aria-label="GitHub 贡献热力图" data-calendar="<?php echo esc_url(rest_url('blog/v1/calendar')); ?>">
        <header>
            <h3>GitHub 贡献</h3>
            <a href="<?php echo esc_url(BLOG_CUSTOM_GITHUB_URL); ?>" target="_blank" rel="noopener noreferrer">@<?php echo esc_html(BLOG_CUSTOM_GITHUB_USER); ?> <svg aria-hidden="true" viewBox="0 0 24 24" width="1em" height="1em" stroke="currentColor" stroke-width="2" fill="none"><path d="M5 19 19 5M5 5h14v14"/></svg></a>
        </header>
        <p class="github-summary" role="status">在 GitHub 查看过去一年的贡献记录</p>
        <div class="github-scroll" hidden>
            <div class="github-grid" role="group" aria-label="按方向键查看每天的贡献"></div>
        </div>
        <div class="github-caption" hidden>
            <output></output>
            <span class="github-scale" aria-hidden="true">少 <i></i><i data-level="1"></i><i data-level="2"></i><i data-level="3"></i><i data-level="4"></i> 多</span>
        </div>
    </section>
    <?php
}
