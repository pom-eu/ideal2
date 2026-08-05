<?php declare(strict_types=1);

namespace POM\iDEAL\Worldline\Resources;

use DateTime;

readonly class Transaction
{
    public function __construct(
        private string $transactionId,
        private ?DateTime $expire,
        private string $redirectUrl,
    )
    {
    }

    /**
     * @return string
     */
    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    /**
     * @return DateTime|null
     */
    public function getExpire(): ?DateTime
    {
        return $this->expire;
    }

    /**
     * @return string
     */
    public function getRedirectUrl(): string
    {
        return $this->redirectUrl;
    }

    public static function fromArray(array $data): self
    {
        $expiryTimestamp = $data['CommonPaymentData']['ExpiryDateTimestamp'] ?? null;

        return new self(
            $data['CommonPaymentData']['PaymentId'],
            $expiryTimestamp !== null ? new DateTime($expiryTimestamp) : null,
            $data['Links']['RedirectUrl']['Href'],
        );
    }
}