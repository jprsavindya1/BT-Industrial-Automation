<?php

namespace App\Services;

use Illuminate\Http\Request;
use lbuchs\WebAuthn\Binary\ByteBuffer;
use lbuchs\WebAuthn\WebAuthn;

class WebAuthnService
{
    public function makeServer(Request $request): WebAuthn
    {
        $rpName = 'BT Industrial Automation';
        $rpId = $this->resolveRpId($request);

        return new WebAuthn(
            $rpName,
            $rpId,
            ['android-key', 'android-safetynet', 'apple', 'fido-u2f', 'none', 'packed', 'tpm'],
            true
        );
    }

    public function resolveRpId(Request $request): string
    {
        $host = strtolower(trim((string) $request->getHost()));

        // Strip trailing dot if present
        return rtrim($host, '.') ?: 'localhost';
    }

    public function base64UrlDecode(string $encoded): string
    {
        return ByteBuffer::fromBase64Url($encoded)->getBinaryString();
    }

    public function base64UrlEncode(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }

    public function detectDeviceName(?string $userAgent): string
    {
        return SessionDeviceService::parseUserAgent($userAgent)['label'];
    }
}
