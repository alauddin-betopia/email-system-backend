<?php
namespace App\Services;

use App\Helpers\EmailTemplateHelper;
use App\Models\Email;

class EmailRenderer
{
    /**
     * Render template or email body to HTML and plaintext
     * @param array $options [template_id|email_id, vars]
     * @return array ['html'=>..., 'text'=>...]
     */
    public function render(array $options): array
    {
        $html = '';
        $vars = $options['vars'] ?? [];

        if (!empty($options['template_id'])) {
            $template = \App\Models\EmailTemplate::find($options['template_id']);
            if ($template) {
                $html = $template->body ?? '';
            }
        } elseif (!empty($options['email_id'])) {
            $email = Email::with('template')->find($options['email_id']);
            if ($email) {
                $html = $email->template_id ? ($email->template->body ?? '') : ($email->body ?? '');
            }
        } elseif (isset($options['html'])) {
            $html = $options['html'];
        }

        if (!is_array($vars)) $vars = [];
        if (!empty($vars)) {
            $html = EmailTemplateHelper::render($html, $vars);
        }

        return [
            'html' => $html,
            'text' => strip_tags($html),
        ];
    }
}
