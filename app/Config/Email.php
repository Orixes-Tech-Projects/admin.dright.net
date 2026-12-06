<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    /**
     * Optional overrides via PHP constants in index.php:
     * MAIL_FROM_EMAIL, MAIL_FROM_NAME, MAIL_PROTOCOL,
     * MAIL_SMTP_HOST, MAIL_SMTP_USER, MAIL_SMTP_PASS, MAIL_SMTP_PORT, MAIL_SMTP_CRYPTO
     */
    public string $fromEmail;
    public string $fromName;
    public string $recipients = '';
    public string $userAgent = 'D-RIGHT Admin';
    public string $protocol;
    public string $mailPath = '/usr/sbin/sendmail';
    public string $SMTPHost;
    public string $SMTPUser;
    public string $SMTPPass;
    public int $SMTPPort;
    public int $SMTPTimeout = 20;
    public bool $SMTPKeepAlive = false;
    public string $SMTPCrypto;
    public bool $wordWrap = true;
    public int $wrapChars = 76;
    public string $mailType = 'html';
    public string $charset = 'UTF-8';
    public bool $validate = false;
    public int $priority = 3;
    public string $CRLF = "\r\n";
    public string $newline = "\r\n";
    public bool $BCCBatchMode = false;
    public int $BCCBatchSize = 200;
    public bool $DSN = false;

    public function __construct()
    {
        parent::__construct();

        $this->fromEmail = defined('MAIL_FROM_EMAIL') && MAIL_FROM_EMAIL !== ''
            ? MAIL_FROM_EMAIL
            : 'noreply@dright.net';
        $this->fromName = defined('MAIL_FROM_NAME') && MAIL_FROM_NAME !== ''
            ? MAIL_FROM_NAME
            : 'D-RIGHT Book Demo';

        $hasSmtp = defined('MAIL_SMTP_HOST') && MAIL_SMTP_HOST !== '';
        $this->protocol = defined('MAIL_PROTOCOL') && MAIL_PROTOCOL !== ''
            ? MAIL_PROTOCOL
            : ($hasSmtp ? 'smtp' : 'mail');

        $this->SMTPHost = $hasSmtp ? MAIL_SMTP_HOST : '';
        $this->SMTPUser = defined('MAIL_SMTP_USER') ? (string) MAIL_SMTP_USER : '';
        $this->SMTPPass = defined('MAIL_SMTP_PASS') ? (string) MAIL_SMTP_PASS : '';
        $this->SMTPPort = defined('MAIL_SMTP_PORT') ? (int) MAIL_SMTP_PORT : 587;
        $this->SMTPCrypto = defined('MAIL_SMTP_CRYPTO') ? (string) MAIL_SMTP_CRYPTO : 'tls';
    }
}
