<?php
declare(strict_types=1);

namespace Security;

class SecurityHeaders
{
    private bool $isProduction;

    public function __construct(bool $isProduction = false)
    {
        $this->isProduction = $isProduction;
    }

    public function sendAll(): void
    {
        if (headers_sent()) {
            return;
        }

        $this->sendContentType();
        $this->sendXFrameOptions();
        $this->sendXContentTypeOptions();
        $this->sendXPermittedCrossDomainPolicies();
        $this->sendReferrerPolicy();
        $this->sendPermissionsPolicy();
        $this->sendXSSProtection();
        $this->sendHsts();
        $this->sendCsp();
    }

    private function sendContentType(): void
    {
        header('Content-Type: text/html; charset=UTF-8');
    }

    private function sendXFrameOptions(): void
    {
        header('X-Frame-Options: DENY');
    }

    private function sendXContentTypeOptions(): void
    {
        header('X-Content-Type-Options: nosniff');
    }

    private function sendXPermittedCrossDomainPolicies(): void
    {
        header('X-Permitted-Cross-Domain-Policies: none');
    }

    private function sendReferrerPolicy(): void
    {
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }

    private function sendPermissionsPolicy(): void
    {
        header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    }

    private function sendXSSProtection(): void
    {
        header('X-XSS-Protection: 1; mode=block');
    }

    private function sendHsts(): void
    {
        if ($this->isProduction) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }

    private function sendCsp(): void
    {
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline'",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data:",
            "font-src 'self'",
            "connect-src 'self'",
            "frame-ancestors 'none'",
            "form-action 'self'",
            "base-uri 'self'",
        ]);

        header("Content-Security-Policy: $csp");
    }

    public function sendApiHeaders(): void
    {
        if (headers_sent()) {
            return;
        }

        header('Content-Type: application/json; charset=UTF-8');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
    }
}
