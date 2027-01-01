
<?php

if (!defined('QA_VERSION')) {
    header('Location: ../../');
    exit;
}

class qa_html_theme_layer extends qa_html_theme_base
{
    /**
     * Check whether the current request is the Following Feed page.
     *
     * @return bool
     */
    private function is_following_feed_page()
    {
        $slug = trim((string)qa_opt('following_feed_page_slug'));

        if ($slug === '') {
            $slug = FOLLOWING_FEED_PAGE_PATH;
        }

        return qa_request_part(0) === $slug;
    }


    /**
     * Set Following Feed template.
     */
    public function doctype()
    {
        if ($this->is_following_feed_page()) {
            // Avoid changing this so it keeps consistency through multiple plugins.
            $this->template = 'following-feed';
        }

        parent::doctype();
    }


    /**
     * Add a dedicated class to the Following Feed message list.
     */
    public function message_list($list)
    {
        if ($this->is_following_feed_page()) {
            $list['tags'] = trim(
                (isset($list['tags']) ? $list['tags'] . ' ' : '') .
                'class="following-feed-list"'
            );
        }

        parent::message_list($list);
    }
}
