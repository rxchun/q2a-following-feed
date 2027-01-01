<?php

if (!defined('QA_VERSION')) {
    header('Location: ../../');
    exit;
}

require_once dirname(__FILE__) . '/inc/following-feed-utils.php';

define('FOLLOWING_FEED_PAGE_PATH', 'following-feed');

qa_register_plugin_module(
    'module',
    'admin/admin.php',
    'following_feed_admin',
    'Following Feed'
);

qa_register_plugin_module(
    'page',
    'pages/following-feed-page.php',
    'following_feed_page',
    'Following Feed'
);

qa_register_plugin_layer(
    'layers/following-feed-layer.php',
    'Following Feed Layer'
);

qa_register_plugin_phrases(
    'lang/qa-lang.php',
    'following_feed_lang'
);
