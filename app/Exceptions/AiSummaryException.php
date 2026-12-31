<?php

namespace App\Exceptions;

/**
 * Kesalahan yang aman ditampilkan ke pengguna saat proses Rangkuman AI gagal.
 * Pesan tidak boleh memuat API key atau detail internal lainnya.
 *
 * Turunan AiServiceException agar kegagalan bersama dari GeminiClient (kunci
 * kosong, timeout, kuota habis) juga tertangkap oleh penanganan Rangkuman AI.
 */
class AiSummaryException extends AiServiceException {}
