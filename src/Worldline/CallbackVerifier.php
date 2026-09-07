<?php declare(strict_types=1);

namespace POM\iDEAL\Worldline;

readonly class CallbackVerifier
{
    public function __construct(private string $acquirerCertificate)
    {
    }

    public function verify(string $callbackResponse, ?array $headers = null): bool
    {
        // Decode the JSON string
        $data = json_decode($callbackResponse);

        // Encode the data back to JSON without formatting
        $plainJson          = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $calculatedDigest   = 'SHA-256=' . base64_encode(hash('sha256', $plainJson, true));

        // get headers
        if (is_null($headers)) {
            $digest     = $_SERVER['HTTP_DIGEST'] ?? '';
            $signature  = $_SERVER['HTTP_SIGNATURE'] ?? '';
            $requestId  = $_SERVER['HTTP_X_REQUEST_ID'] ?? '';
            $dateTime   = $_SERVER['HTTP_MESSAGECREATEDATETIME'] ?? '';
        } else {
            $digest     = $headers['HTTP_DIGEST'];
            $signature  = $headers['HTTP_SIGNATURE'];
            $requestId  = $headers['HTTP_X_REQUEST_ID'];
            $dateTime   = $headers['HTTP_MESSAGECREATEDATETIME'];
        }

        // Check if digest is the same as the one given in the header by Worldline
        if ($digest !== $calculatedDigest) {
            return false;
        }

        $headersGiven = sprintf("messagecreatedatetime: %s\nx-request-id: %s\ndigest: %s", $dateTime, $requestId, $digest);

        // Get the signature
        $items = explode(',', $signature);
        $signature = str_replace(['signature="', '"', ' '], '', $items[3]);

        // Signature to be verified
        $signature = base64_decode($signature);

        // verify response
        $verified = openssl_verify($headersGiven, $signature, $this->acquirerCertificate, OPENSSL_ALGO_SHA256);

        return $verified === 1;
    }
}
