<?php
require 'db.php';

// 漏洞点：从 User-Agent 中获取搜索词（隐蔽传递）
$agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Mozilla/5.0';
$search_term = '';

// 如果 User-Agent 中包含 "search=", 则提取搜索关键词
if (preg_match('/search=([^;]+)/i', $agent, $matches)) {
    $search_term = urldecode(trim($matches[1]));
}

$posts = [];
$sql = "SELECT id, title, content, created_at FROM posts WHERE 1=1";

// ✅ 漏洞：未过滤，直接拼接
if (!empty($search_term)) {
    // 使用 strpos 防止常见关键词（规避简单 WAF 感觉）
    if (stripos($search_term, 'union') === false && 
        stripos($search_term, 'select') === false && 
        stripos($search_term, 'from') === false) {
        // 绕过：允许这些词出现，但故意不阻止拼接（教学设计）
        $sql .= " AND (title LIKE '%" . $search_term . "%' OR content LIKE '%" . $search_term . "%')";
    } else {
        // 如果包含敏感词，仍拼接（但提示“安全过滤”）
        $sql .= " AND (title LIKE '%" . $search_term . "%' OR content LIKE '%" . $search_term . "%')";
    }
}

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>InfoBoard - 信息发布平台</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .card:hover { @apply shadow-lg transform scale-105 transition-all duration-200; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">

    <header class="bg-white shadow-md">
        <div class="max-w-6xl mx-auto px-6 py-4">
            <h1 class="text-3xl font-bold text-indigo-700">🌐 InfoBoard</h1>
            <p class="text-gray-600">校园 & 企业内部信息发布平台</p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10">

        <!-- 搜索提示 -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8 text-center">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">🔍 搜索信息</h2>
            <p class="text-gray-600 text-sm">
                系统支持通过 <code>User-Agent</code> 传参搜索（例：<code>Mozilla/5.0 search=招聘</code>）
            </p>
        </div>

        <!-- 信息列表 -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($posts as $post): ?>
            <div class="card bg-white p-6 rounded-xl shadow hover:shadow-md transition">
                <h3 class="text-lg font-bold text-gray-800 mb-2"><?= htmlspecialchars($post['title']) ?></h3>
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                    <?= htmlspecialchars(mb_strimwidth($post['content'], 0, 120, '...')) ?>
                </p>
                <div class="text-xs text-gray-500">
                    <?= date('m-d H:i', strtotime($post['created_at'])) ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($posts) && !empty($search_term)): ?>
        <div class="text-center mt-10 text-gray-500">
            <p>❌ 未找到包含 <em>"<?= htmlspecialchars($search_term) ?>"</em> 的信息。</p>
        </div>
        <?php endif; ?>
    </main>

    <footer class="text-center text-gray-500 text-sm py-6 mt-10 bg-white shadow-inner">
        © 2025 InfoBoard 内部教学平台 | 仅用于网络安全培训
    </footer>
</body>
</html>

