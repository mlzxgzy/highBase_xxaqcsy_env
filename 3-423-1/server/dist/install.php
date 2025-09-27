<?php
require 'db.php';

$sql = "CREATE DATABASE IF NOT EXISTS infoboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;";
$conn->query($sql);
$conn->select_db('infoboard');

$table = "
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
";
$conn->query($table);

// 插入测试数据
$posts = [
    ['title' => '紧急通知：系统维护', 'content' => '本周六凌晨 2:00-4:00 进行系统升级维护，请提前保存工作。'],
    ['title' => '校园招聘启动', 'content' => '2025 届校园招聘已开启，岗位包括后端开发、前端开发、安全工程师。'],
    ['title' => '网络安全讲座', 'content' => '本周五下午 14:00 在 A501 举行网络安全实战讲座，欢迎参加。'],
    ['title' => '食堂新增窗口', 'content' => '一楼食堂新增川菜窗口，欢迎品尝！'],
    ['title' => '实验室开放申请', 'content' => '实验室 B203 现开放夜班使用申请，请提交表单至管理员。']
];

foreach ($posts as $post) {
    $title = $conn->real_escape_string($post['title']);
    $content = $conn->real_escape_string($post['content']);
    $conn->query("INSERT INTO posts (title, content) VALUES ('$title', '$content')");
}

$conn->query("CREATE TABLE IF NOT EXISTS flags (flag TEXT NOT NULL)");
$conn->query("INSERT INTO flags (flag) VALUES ('flag{you_can_not_find_me_ha_ha}')");

echo "✅ 数据库初始化完成！";

