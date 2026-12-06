<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Kegagalan WhatsApp Cloud API. Kode error Meta disimpan terpisah agar bisa
 * ditampilkan di inbox tanpa membocorkan token atau detail internal.
 */
class WhatsAppApiException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly string $errorCode = 'unknown',
        int $httpStatus = 0,
    ) {
        parent::__construct($message, $httpStatus);
    }

    /**
     * Error jaringan, 429, dan 5xx masih layak dicoba ulang; 4xx permanen tidak.
     */
    public function isRetryable(): bool
    {
        // Kesalahan konfigurasi/ID tidak akan membaik dengan retry.
        if (in_array($this->errorCode, ['not_configured', 'missing_wamid', 'missing_contact'], true)) {
            return false;
        }

        $status = $this->getCode();

        return $status === 0 || $status === 429 || $status >= 500;
    }
}
