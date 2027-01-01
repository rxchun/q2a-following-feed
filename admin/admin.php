
<?php

if (!defined('QA_VERSION')) {
    header('Location: ../../');
    exit;
}

class following_feed_admin
{
    /**
     * Generate the Following Feed admin form.
     */
    public function admin_form(&$qa_content)
    {
        require_once dirname(__FILE__) . '/../inc/following-feed-utils.php';
        
        $saved = false;

        if (qa_clicked('following_feed_save_options')) {

            // Save custom page title.
            $title = trim(qa_post_text('following_feed_page_title'));

            qa_set_option('following_feed_page_title', $title);

            // Save normalized page URL slug.
            $slug = following_feed_normalize_page_path(
                qa_post_text('following_feed_page_slug')
            );

            qa_set_option('following_feed_page_slug', $slug);

            $saved = true;
        }

        return array(
            'ok' => $saved
                ? '<p>' . qa_lang_html('following_feed_lang/admin_options_saved') . '</p>'
                : '',

            'fields' => array(

                // Page title.
                array(
                    'type' => 'text',
                    'label' => qa_lang_html('following_feed_lang/admin_page_title'),
                    'tags' => 'name="following_feed_page_title"',
                    'value' => qa_opt('following_feed_page_title'),
                    'note' => qa_lang_html('following_feed_lang/admin_page_title_note'),
                ),

                // Page URL slug.
                array(
                    'type' => 'text',
                    'label' => qa_lang_html('following_feed_lang/admin_page_slug'),
                    'tags' => 'name="following_feed_page_slug"',
                    'value' => qa_opt('following_feed_page_slug'),
                    'note' => qa_lang_html('following_feed_lang/admin_page_slug_note'),
                ),
            ),

            'buttons' => array(
                array(
                    'label' => qa_lang_html('main/save_button'),
                    'tags' => 'name="following_feed_save_options"',
                ),
            ),
        );
    }
}
