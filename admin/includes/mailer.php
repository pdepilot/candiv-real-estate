<?php
declare(strict_types=1);

const CANDIV_MAIL_NAME = 'CANDIV Real Estate';
const CANDIV_MAIL_EMAIL = 'candivgroup@gmail.com';
const CANDIV_MAIL_PHONE = '+234 707 146 0320';
const CANDIV_MAIL_ADDRESS = 'Owerri, Imo State, Nigeria';

function candiv_base_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (string)$_SERVER['SERVER_PORT'] === '443');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
    $dir = preg_replace('#/admin/[^/]+$#', '', $script) ?? '';
    $parts = [];
    foreach (explode('/', $dir) as $part) {
        if ($part === '') {
            continue;
        }
        $parts[] = rawurlencode(rawurldecode($part));
    }
    return ($https ? 'https://' : 'http://') . $host . ($parts ? '/' . implode('/', $parts) : '');
}

function candiv_apply_tokens(string $text, string $name, string $email): string
{
    $safeName = trim($name) !== '' ? trim($name) : 'there';
    return str_replace(['{{name}}', '{{email}}'], [$safeName, $email], $text);
}

function candiv_email_html(string $subject, string $bodyText, string $name, string $email): string
{
    $base = candiv_base_url();
    $logo = $base . '/img/candivlogo.png';
    $home = $base . '/index';
    $personalized = candiv_apply_tokens($bodyText, $name, $email);
    $paragraphs = preg_split("/\r\n|\n|\r/", $personalized) ?: [];
    $htmlBody = '';
    foreach ($paragraphs as $paragraph) {
        $paragraph = trim($paragraph);
        if ($paragraph === '') {
            $htmlBody .= '<div style="height:12px;line-height:12px;">&nbsp;</div>';
            continue;
        }
        $htmlBody .= '<p style="margin:0 0 14px;font-family:Georgia,\'Times New Roman\',serif;font-size:16px;line-height:1.7;color:#17242d;">'
            . htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8')
            . '</p>';
    }

    $safeSubject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
    $logoEsc = htmlspecialchars($logo, ENT_QUOTES, 'UTF-8');
    $homeEsc = htmlspecialchars($home, ENT_QUOTES, 'UTF-8');

    return '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'
        . $safeSubject
        . '</title></head><body style="margin:0;padding:0;background:#f5f5f2;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f2;padding:28px 12px;">'
        . '<tr><td align="center">'
        . '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#fdfbf6;border:1px solid #ded8cb;">'
        . '<tr><td align="center" style="background:#071722;padding:28px 24px 22px;">'
        . '<a href="' . $homeEsc . '" style="text-decoration:none;">'
        . '<img src="' . $logoEsc . '" alt="CANDIV Real Estate" width="280" style="display:block;width:280px;max-width:88%;height:auto;border:0;">'
        . '</a></td></tr>'
        . '<tr><td style="height:4px;background:#d6b46a;font-size:0;line-height:0;">&nbsp;</td></tr>'
        . '<tr><td style="padding:32px 32px 12px;">' . $htmlBody . '</td></tr>'
        . '<tr><td style="background:#071722;padding:22px 28px;color:#f6efe0;">'
        . '<p style="margin:0 0 6px;font-family:Georgia,serif;font-size:18px;letter-spacing:.12em;color:#e2c888;">CANDIV REAL ESTATE</p>'
        . '<p style="margin:0 0 4px;font-family:Arial,sans-serif;font-size:13px;line-height:1.6;color:#f6efe0;">' . htmlspecialchars(CANDIV_MAIL_ADDRESS, ENT_QUOTES, 'UTF-8') . '</p>'
        . '<p style="margin:0 0 4px;font-family:Arial,sans-serif;font-size:13px;line-height:1.6;color:#f6efe0;">' . htmlspecialchars(CANDIV_MAIL_PHONE, ENT_QUOTES, 'UTF-8') . '</p>'
        . '<p style="margin:0;font-family:Arial,sans-serif;font-size:13px;line-height:1.6;"><a href="mailto:' . htmlspecialchars(CANDIV_MAIL_EMAIL, ENT_QUOTES, 'UTF-8') . '" style="color:#e2c888;text-decoration:none;">' . htmlspecialchars(CANDIV_MAIL_EMAIL, ENT_QUOTES, 'UTF-8') . '</a></p>'
        . '</td></tr></table></td></tr></table></body></html>';
}

function candiv_send_email(string $toEmail, string $toName, string $subject, string $bodyText): ?string
{
    $html = candiv_email_html($subject, $bodyText, $toName, $toEmail);
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . CANDIV_MAIL_NAME . ' <' . CANDIV_MAIL_EMAIL . '>',
        'Reply-To: ' . CANDIV_MAIL_EMAIL,
        'X-Mailer: CANDIV-Email-Center',
    ];
    $previous = ini_get('sendmail_from');
    ini_set('sendmail_from', CANDIV_MAIL_EMAIL);
    $sent = @mail($toEmail, $encodedSubject, $html, implode("\r\n", $headers));
    if ($previous !== false) {
        ini_set('sendmail_from', (string)$previous);
    }
    if ($sent) {
        return null;
    }
    $last = error_get_last();
    $detail = is_array($last) ? (string)($last['message'] ?? '') : '';
    if ($detail === '') {
        $detail = 'The server mail program did not accept the message.';
    }
    return $detail;
}
