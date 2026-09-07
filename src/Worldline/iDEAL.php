<?php declare(strict_types=1);

namespace POM\iDEAL\Worldline;

use DateInterval;
use DateTime;
use Exception;
use POM\iDEAL\Exceptions\IDEALException;
use POM\iDEAL\Worldline\Requests\AccessTokenRequest;
use POM\iDEAL\Worldline\Requests\TransactionRequest;
use POM\iDEAL\Worldline\Requests\TransactionStatusRequest;
use POM\iDEAL\Worldline\Resources\AccessToken;

readonly class iDEAL
{

    private AccessToken $accessToken;
    /**
     * @param Config $config
     */
    public function __construct(private Config $config)
    {
        $this->accessToken = $this->retrieveAccessToken();
    }

    /**
     * @return AccessTokenRequest|AccessToken
     * @throws IDEALException
     * @throws \Psr\SimpleCache\InvalidArgumentException
     */
    public function retrieveAccessToken(): AccessToken
    {
        $cache      = $this->config->getCache();
        $bankName   = preg_replace('/[^a-zA-Z0-9_]/', '', get_class($this->config->getBank()));
        $cacheKey   = $this->config->getCachePrefix() . '.accessToken.'.$bankName.'.'.$this->config->getMerchantId();
        $accessTokenCache = $cache->get($cacheKey);

        if (!empty($accessTokenCache)) {
            return new AccessToken($accessTokenCache);
        }

        $accessToken = (new AccessTokenRequest($this))->execute();

        $cache->set($cacheKey, $accessToken->getToken(), $accessToken->getExpire());

        return new AccessToken($accessToken->getToken());
    }

    /**
     * @throws IDEALException
     */
    public function createTransactionRequest(): TransactionRequest
    {
        return new TransactionRequest(
            $this
        );
    }

    /**
     * @throws IDEALException
     */
    public function doStatusRequest(): TransactionStatusRequest
    {
        return new TransactionStatusRequest(
            $this
        );
    }

    /**
     * @return Config
     */
    public function getConfig(): Config
    {
        return $this->config;
    }

    /**
     * @return AccessToken
     */
    public function getAccessToken(): AccessToken
    {
        return $this->accessToken;
    }
}