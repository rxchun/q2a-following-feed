
<?php

if (!defined('QA_VERSION')) {
    header('Location: ../../');
    exit;
}


/**
 * Get the Following Feed page URL slug.
 *
 * Uses the custom admin slug if configured,
 * otherwise falls back to the default path.
 *
 * @return string
 */
function following_feed_page_path()
{
    $slug = trim((string)qa_opt('following_feed_page_slug'));

    if ($slug === '') {
        return FOLLOWING_FEED_PAGE_PATH;
    }

    return $slug;
}


/**
 * Normalize a custom Following Feed page URL slug.
 *
 * Allows lowercase letters, numbers and hyphens.
 *
 * @param string $slug
 * @return string
 */
function following_feed_normalize_page_path($slug)
{
    $slug = strtolower(trim($slug));

    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

    return trim($slug, '-');
}


/**
 * Get the Following Feed page title.
 *
 * Uses the custom admin title if configured,
 * otherwise falls back to the language phrase.
 *
 * @return string
 */
function following_feed_page_title()
{
    $title = trim((string)qa_opt('following_feed_page_title'));

    if ($title === '') {
        $title = qa_lang('following_feed_lang/page_title');
    }

    return $title;
}

/**
 * Build a select specification for the Following Feed.
 *
 * Retrieves public wall posts written by users followed
 * by the current user, exclusively on their own walls.
 *
 * @param int $userid
 * @return array
 */
function following_feed_selectspec($userid)
{
    require_once QA_INCLUDE_DIR . 'db/selects.php';
    require_once QA_INCLUDE_DIR . 'app/updates.php';

    return array(
        'columns' => qa_db_messages_columns(),

        'source' => '
            ^messages

            INNER JOIN ^userfavorites AS followed
                ON followed.entityid = ^messages.fromuserid

            LEFT JOIN ^users AS ufrom
                ON ^messages.fromuserid = ufrom.userid

            LEFT JOIN ^users AS uto
                ON ^messages.touserid = uto.userid

            WHERE followed.userid=#
            AND followed.entitytype=$
            AND ^messages.type=$
            AND ^messages.fromuserid = ^messages.touserid
            AND ^messages.touserid = followed.entityid
        ',

        'arguments' => [
            (int)$userid,
            QA_ENTITY_USER,
            'PUBLIC'
        ],

        'arraykey' => 'messageid',
    );
}


/**
 * Count all posts in the current user's Following Feed.
 *
 * @param int $userid
 * @return int
 */
function following_feed_count($userid)
{
    $selectspec = following_feed_selectspec($userid);

    $countspec = qa_db_selectspec_count($selectspec);

    $result = qa_db_select_with_pending($countspec);

    return (int)(isset($result['count']) ? $result['count'] : 0);
}


/**
 * Retrieve paginated posts for the Following Feed.
 *
 * Newest posts appear first.
 *
 * @param int $userid
 * @param int $start
 * @param int $limit
 * @return array
 */
function following_feed_get_messages($userid, $start, $limit)
{
    $selectspec = following_feed_selectspec($userid);

    $selectspec['source'] .= '
        ORDER BY ^messages.created DESC, ^messages.messageid DESC
        LIMIT #, #
    ';

    $selectspec['arguments'][] = max(0, (int)$start);
    $selectspec['arguments'][] = max(1, (int)$limit);

    $messages = qa_db_select_with_pending($selectspec);

    return array_values($messages);
}
