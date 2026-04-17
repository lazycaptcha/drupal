<?php

namespace Drupal\lazycaptcha\Service;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;

/**
 * HTTP client for the LazyCaptcha verification API.
 */
class LazyCaptchaClient {

    public function __construct(
        private ConfigFactoryInterface $configFactory,
        private ClientInterface $httpClient,
        private LoggerChannelFactoryInterface $loggerFactory,
    ) {}

    /**
     * Verify a LazyCaptcha token.
     *
     * @return array{success: bool, score?: float, error?: string}
     */
    public function verify(string $token, ?string $remoteIp = null): array {
        if ($token === '') {
            return ['success' => FALSE, 'error' => 'missing_token'];
        }

        $config = $this->configFactory->get('lazycaptcha.settings');
        $secret = trim((string) $config->get('secret_key'));

        if ($secret === '') {
            return ['success' => FALSE, 'error' => 'misconfigured'];
        }

        $baseUrl = rtrim((string) $config->get('base_url') ?: 'https://lazycaptcha.com', '/');
        $timeout = (int) ($config->get('timeout') ?: 5);

        $payload = [
            'secret' => $secret,
            'token' => $token,
        ];
        if ($remoteIp !== NULL) {
            $payload['remote_ip'] = $remoteIp;
        }

        try {
            $response = $this->httpClient->request('POST', $baseUrl . '/api/captcha/v1/verify', [
                'json' => $payload,
                'timeout' => $timeout,
                'headers' => ['Accept' => 'application/json'],
            ]);

            $body = json_decode((string) $response->getBody(), TRUE);
            if (!is_array($body)) {
                return ['success' => FALSE, 'error' => 'invalid_response'];
            }
            return $body;
        }
        catch (GuzzleException $e) {
            $this->loggerFactory->get('lazycaptcha')->warning('Verify request failed: @msg', ['@msg' => $e->getMessage()]);
            return ['success' => FALSE, 'error' => 'request_failed'];
        }
    }

    public function check(string $token, ?string $remoteIp = null): bool {
        return (bool) ($this->verify($token, $remoteIp)['success'] ?? FALSE);
    }
}
