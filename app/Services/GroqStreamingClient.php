<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use JsonException;
use Throwable;

class GroqStreamingClient
{
    /**
     * @param array{
     *     model: string,
     *     messages: list<array{role: string, content: string}>,
     *     temperature: int,
     *     max_completion_tokens: int,
     *     top_p: int,
     *     stream: bool,
     *     reasoning_effort: string,
     *     stop: null
     * } $payload
     * @param  callable(string): void  $onChunk
     *
     * @throws ConnectionException
     * @throws JsonException
     */
    public function streamCompletion(array $payload, string $apiKey, callable $onChunk): int
    {
        if (! function_exists('curl_init')) {
            throw new ConnectionException('PHP cURL is required to stream Groq responses.');
        }

        $handle = curl_init(rtrim(config('services.groq.base_url'), '/').'/chat/completions');
        if ($handle === false) {
            throw new ConnectionException('Could not initialize the Groq HTTP connection.');
        }

        $status = 0;
        $callbackException = null;
        $options = [
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 75,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode(
                $payload,
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE,
            ),
            CURLOPT_HTTPHEADER => [
                'Accept: text/event-stream',
                'Authorization: Bearer '.$apiKey,
                'Content-Type: application/json',
            ],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HEADERFUNCTION => static function (\CurlHandle $handle, string $header) use (&$status): int {
                if (preg_match('/^HTTP\/\S+\s+(\d{3})/i', $header, $matches) === 1) {
                    $status = (int) $matches[1];
                }

                return strlen($header);
            },
            CURLOPT_WRITEFUNCTION => static function (\CurlHandle $handle, string $chunk) use (&$callbackException, &$status, $onChunk): int {
                if ($status >= 200 && $status < 300) {
                    try {
                        $onChunk($chunk);
                    } catch (Throwable $exception) {
                        $callbackException = $exception;

                        return 0;
                    }
                }

                return strlen($chunk);
            },
        ];

        $caBundle = config('services.groq.ca_bundle');
        if (is_string($caBundle) && $caBundle !== '') {
            if (! is_file($caBundle)) {
                throw new ConnectionException('The configured Groq CA bundle file does not exist.');
            }

            $options[CURLOPT_CAINFO] = $caBundle;
        } elseif (
            PHP_OS_FAMILY === 'Windows'
            && defined('CURLOPT_SSL_OPTIONS')
            && defined('CURLSSLOPT_NATIVE_CA')
        ) {
            $options[CURLOPT_SSL_OPTIONS] = CURLSSLOPT_NATIVE_CA;
        }

        if (! curl_setopt_array($handle, $options)) {
            throw new ConnectionException('Could not configure the Groq HTTP connection.');
        }

        if (curl_exec($handle) === false) {
            if ($callbackException !== null) {
                throw $callbackException;
            }

            throw new ConnectionException(curl_error($handle) ?: 'The Groq HTTP connection failed.');
        }

        if ($callbackException !== null) {
            throw $callbackException;
        }

        return $status;
    }
}
