<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ThirdPartyMailService
{
    
    protected string $endpoint = 'https://aws.erav.lk/Temp/bf360/eravawsmail.php';

    /**
     * Send email via the external webmail service.
     *
     * @param string $recipientName Recipient name (maps to 'contname' / 'inquire_now')
     * @param string|array $recipients Single email or array of emails (maps to 'replyto' as a@b.com;)
     * @param string $subject Email subject (maps to 'contsubj')
     * @param string $htmlBody HTML content of the email
     * @param string|null $plainTextBody Optional plain text fallback
     * @return bool
     */
    public function send(string $recipientName, string|array $recipients, string $subject, string $htmlBody, ?string $plainTextBody = null): bool
    {
        if (is_array($recipients)) {
            $formattedRecipients = implode(';', array_filter($recipients)) . ';';
            $singleEmail = reset($recipients);
        } else {
            $trimmed = trim($recipients);
            $formattedRecipients = str_ends_with($trimmed, ';') ? $trimmed : $trimmed . ';';
            $singleEmail = rtrim($trimmed, ';');
        }

        $plain = $plainTextBody ?? strip_tags(str_replace(['<br>', '<br />', '<br/>', '</p>'], "\n", $htmlBody));

        try {
            $response = Http::asForm()->withoutVerifying()->timeout(15)->post($this->endpoint, [
                // Form submit triggers
                'inquire_now'   => $recipientName ?: 'submit',
                'submit'        => 'inquire_now',

                // Recipient fields
                'replyto'       => $formattedRecipients,
                'to'            => $singleEmail,
                'email'         => $singleEmail,
                'contemail'     => $singleEmail,

                // Name fields
                'contname'      => $recipientName,
                'name'          => $recipientName,
                'fullname'      => $recipientName,

                // Phone/Tel (often present in contact forms)
                'contphone'     => '',
                'phone'         => '',
                'telephone'     => '',
                'conttel'       => '',

                // Subject
                'contsubj'      => $subject,
                'subject'       => $subject,

                // Message body variations
                // NOTE: 'contsubj' pairs with 'contmsg' / 'cont_msg' in standard PHP contact form scripts!
                'contmsg'       => $htmlBody,
                'cont_msg'      => $htmlBody,
                'contmessage'   => $htmlBody,
                'cont_message'  => $htmlBody,
                'contbody'      => $htmlBody,
                'cont_body'     => $htmlBody,
                'contdesc'      => $htmlBody,
                'cont_desc'     => $htmlBody,
                'message'       => $htmlBody,
                'msg'           => $htmlBody,
                'body'          => $htmlBody,
                'mailbody'      => $htmlBody,
                'mail_body'     => $htmlBody,
                'email_body'    => $htmlBody,
                'comments'      => $htmlBody,
                'comment'       => $htmlBody,
                'description'   => $htmlBody,
                'details'       => $htmlBody,
                'content'       => $htmlBody,
                'text'          => $plain,
                'plain_text'    => $plain,
                'inquiry'       => $htmlBody,
                'enquiry'       => $htmlBody,
            ]);

            // The endpoint returns 200 even when it delivers nothing useful, so
            // only treat an explicit "sent" confirmation as success.
            if ($response->successful() && ! preg_match('/\bsent\b/i', $response->body())) {
                Log::warning('ThirdPartyMailService: 2xx response without a "sent" confirmation', [
                    'recipient' => $formattedRecipients,
                    'body'      => mb_substr($response->body(), 0, 500),
                ]);

                return false;
            }

            if ($response->successful()) {
                Log::info("Email sent successfully via ThirdPartyMailService to {$formattedRecipients}. Server response: " . trim($response->body()));
                return true;
            }

            Log::error('ThirdPartyMailService request failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return false;
        } catch (\Throwable $e) {
            Log::error('ThirdPartyMailService exception: ' . $e->getMessage(), [
                'recipient' => $formattedRecipients,
                'subject'   => $subject,
            ]);

            return false;
        }
    }
}
