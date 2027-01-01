<?php

if (!defined('QA_VERSION')) {
    header('Location: ../../');
    exit;
}

require_once dirname(__FILE__) . '/../inc/following-feed-utils.php';
require_once QA_INCLUDE_DIR . 'app/messages.php';

class following_feed_page
{
    /**
     * Match the 'Following Feed' URL.
     */
    public function match_request($request)
    {
        return $request === following_feed_page_path();
    }


    /**
     * Suggest the page link in Q2A navigation.
     */
    public function suggest_requests()
    {
        return [
            [
                'title' => following_feed_page_title(),
                'request' => following_feed_page_path(),
                'nav' => 'M',
            ],
        ];
    }


    /**
     * Generate 'Following Feed' page.
     */
    public function process_request($request)
    {
        // Prepare page.
        $qa_content = qa_content_prepare();

        $qa_content['title'] = following_feed_page_title();

        // Require login.
        $userid = qa_get_logged_in_userid();

        if (!$userid) {
            $qa_content['error'] = qa_insert_login_links(
                qa_lang('following_feed_lang/error_log_in'),
                qa_request()
            );

            return $qa_content;
        }

        // Pagination.
        $start = qa_get_start();
        $pagesize = $this->get_page_size();

        // Retrieve feed.
        $count = following_feed_count($userid);

        $messages = $this->get_messages(
            $userid,
            $start,
            $pagesize
        );

        // Process deletion requests.
        $qa_content['error'] = $this->process_deletions(
            $userid,
            $messages
        );

        // Prepare message list.
        $qa_content['message_list'] = $this->build_message_list(
            $messages,
            $start
        );

        // Empty feed.
        if ($count === 0) {
            $qa_content['custom'] =
                '<div class="following-feed-empty">' .
                '<p>' .
                qa_lang('following_feed_lang/error_no_wall_posts_yet') .
                '</p>' .
                '</div>';
        }

        // Pagination links.
        $qa_content['page_links'] = $this->build_page_links(
            $start,
            $pagesize,
            $count
        );

        return $qa_content;
    }


    /**
     * Get the effective feed page size.
     */
    private function get_page_size()
    {
        return min(
            max(1, (int)qa_opt('page_size_wall')),
            QA_DB_RETRIEVE_MESSAGES
        );
    }


    /**
     * Retrieve feed messages and apply native Q2A rules.
     */
    private function get_messages($userid, $start, $pagesize)
    {
        $messages = following_feed_get_messages(
            $userid,
            $start,
            $pagesize
        );

        return qa_wall_posts_add_rules(
            $messages,
            $start
        );
    }


    /**
     * Process feed message deletion requests.
     *
     * @return string|null
     */
    private function process_deletions($userid, $messages)
    {
        foreach ($messages as $message) {

            if (
                empty($message['deleteable']) ||
                !qa_clicked('m' . $message['messageid'] . '_dodelete')
            ) {
                continue;
            }

            // Validate form security.
            if (!qa_check_form_security_code(
                'following-feed',
                qa_post_text('code')
            )) {
                return qa_lang('misc/form_security_again');
            }

            // Delete message.
            qa_wall_delete_post(
                $userid,
                qa_get_logged_in_handle(),
                qa_cookie_get(),
                $message
            );

            // Refresh the current feed page.
            qa_redirect(qa_request(), $_GET);

            return null;
        }

        return null;
    }


    /**
     * Build the Q2A message list.
     */
    private function build_message_list($messages, $start)
    {
        $message_list = array(
            'tags' => 'id="followingfeedmessages"',

            'form' => array(
                'tags' => 'name="followingfeed" method="post" action="' .
                    qa_self_html() . '"',

                'style' => 'light',

                'hidden' => array(
                    'qa_click' => '',
                    'start' => qa_html($start),
                    'code' => qa_get_form_security_code(
                        'following-feed'
                    ),
                ),
            ),

            'messages' => array(),
        );

        // Convert messages to Q2A HTML.
        foreach ($messages as $message) {
            $message_list['messages'][] = qa_wall_post_view($message);
        }

        return $message_list;
    }


    /**
     * Build feed pagination links.
     */
    private function build_page_links($start, $pagesize, $count)
    {
        return qa_html_page_links(
            qa_request(),
            $start,
            $pagesize,
            $count,
            qa_opt('pages_prev_next')
        );
    }
}
