<?php
/**
 * 获取账户拥有的全部公开仓库。只缓存页面需要的字段，不在前端请求 GitHub。
 */
defined('ABSPATH') || exit;

function blog_custom_fetch_projects() {
    // 翻页时按名称保持顺序稳定，收齐全部记录后再按推送时间排序。
    $query = <<<'GRAPHQL'
query Projects($login: String!, $cursor: String) {
  user(login: $login) {
    repositories(first: 100, after: $cursor, privacy: PUBLIC, ownerAffiliations: [OWNER],
                 orderBy: {field: NAME, direction: ASC}) {
      totalCount
      pageInfo { hasNextPage endCursor }
      nodes {
        name visibility owner { login }
        description pushedAt createdAt isEmpty isFork isArchived stargazerCount
        primaryLanguage { name color }
      }
    }
  }
}
GRAPHQL;
    $projects = array();
    $cursor = null;
    do {
        $user = blog_custom_github_query($query, array('cursor' => $cursor));
        $page = $user['repositories'] ?? null;
        if (!isset($page['nodes'], $page['totalCount'], $page['pageInfo']['hasNextPage'])) {
            return null;
        }
        foreach ($page['nodes'] as $repo) {
            if (($repo['visibility'] ?? '') !== 'PUBLIC' || strcasecmp($repo['owner']['login'] ?? '', BLOG_CUSTOM_GITHUB_USER) !== 0) {
                return null;
            }
            $pushed = !$repo['isEmpty'] && $repo['pushedAt'];
            $projects[$repo['name']] = array(
                'name' => $repo['name'],
                'description' => trim($repo['description'] ?? ''),
                'language' => $repo['primaryLanguage']['name'] ?? '',
                'color' => sanitize_hex_color($repo['primaryLanguage']['color'] ?? '') ?: '#909296',
                'time' => strtotime($pushed ? $repo['pushedAt'] : $repo['createdAt']),
                'pushed' => $pushed,
                'archived' => $repo['isArchived'],
                'fork' => $repo['isFork'],
                'stars' => (int) $repo['stargazerCount'],
            );
        }
        $more = $page['pageInfo']['hasNextPage'];
        $next = $page['pageInfo']['endCursor'] ?? null;
        if ($more && (!$next || $cursor === $next || !$page['nodes'])) {
            return null;
        }
        $cursor = $next;
    } while ($more);

    // 不用不完整的分页结果覆盖上一次成功同步的列表。
    if (count($projects) !== $page['totalCount']) {
        return null;
    }
    usort($projects, function ($a, $b) {
        return ($b['time'] <=> $a['time']) ?: strnatcasecmp($a['name'], $b['name']);
    });
    return $projects;
}

function blog_custom_project_snapshot($refresh = true) {
    $file = get_temp_dir() . 'blog-projects-' . md5(ABSPATH . BLOG_CUSTOM_GITHUB_USER) . '.json';
    $stream = @fopen($file, 'c+');
    if (!$stream || !flock($stream, $refresh ? LOCK_EX : LOCK_SH)) {
        return array();
    }
    try {
        $cache = json_decode(stream_get_contents($stream), true) ?: array();
        if ($refresh && ($cache['next'] ?? 0) <= time()) {
            $projects = blog_custom_fetch_projects();
            if ($projects !== null) {
                $cache = array(
                    'items' => $projects,
                    'version' => md5(wp_json_encode($projects)),
                    'synced' => time(),
                );
            }
            $cache['stale'] = $projects === null;
            $cache['next'] = time() + ($cache['stale'] ? 60 : 15);
            rewind($stream);
            ftruncate($stream, 0);
            fwrite($stream, wp_json_encode($cache));
        }
        return $cache;
    } finally {
        fclose($stream);
    }
}

function blog_custom_project_rows($items, $preview) {
    $projects = $preview ? array_slice($items, 0, 3) : $items;
    $timezone = new DateTimeZone('Asia/Shanghai');
    require __DIR__ . '/partials/project-rows.php';
}

// 首屏和后续更新共用同一模板，数据没变化时只返回同步状态。
function blog_custom_projects_response($request) {
    $cache = blog_custom_project_snapshot();
    if (!isset($cache['items'])) {
        return new WP_Error('projects_offline', '暂时无法同步公开仓库', array('status' => 503));
    }
    $result = array(
        'version' => $cache['version'],
        'count' => count($cache['items']),
        'synced' => $cache['synced'],
        'stale' => $cache['stale'],
        'retry' => max(1, $cache['next'] - time()),
    );
    if ($request->get_param('version') !== $cache['version']) {
        ob_start();
        blog_custom_project_rows($cache['items'], $request->get_param('view') === 'preview');
        $result['html'] = ob_get_clean();
    }
    $response = rest_ensure_response($result);
    $response->header('Cache-Control', 'no-store');
    return $response;
}

add_action('rest_api_init', function () {
    register_rest_route('blog/v1', '/projects', array(
        'methods' => 'GET',
        'callback' => 'blog_custom_projects_response',
        'permission_callback' => '__return_true',
    ));
});
