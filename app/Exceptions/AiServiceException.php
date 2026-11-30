<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Kegagalan yang bisa ditampilkan langsung ke pengguna saat layanan AI bermasalah.
 */
class AiServiceException extends RuntimeException {}
