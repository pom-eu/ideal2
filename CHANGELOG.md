# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [3.0.0]

### Changed

- **BREAKING** `POM\iDEAL\Worldline\Config` no longer accepts an `acquirerCertificate`
  constructor argument and `getAcquirerCertificate()` has been removed. The certificate was
  only used for verifying webhook signatures, which only Rabobank sends.
- **BREAKING** `POM\iDEAL\Worldline\iDEAL::verifyCallbackResponse()` has been removed. Use the new
  standalone `POM\iDEAL\Worldline\CallbackVerifier` instead, which takes the acquirer certificate
  in its constructor and does not require an `iDEAL` instance or access token:
  `(new CallbackVerifier($acquirerCertificate))->verify($callbackResponse, $headers)`.

## [2.0.0]

### Changed

- **BREAKING** `POM\iDEAL\Worldline\Resources\Transaction::getExpire()` now returns
  `?DateTime` instead of `DateTime`. The Worldline transaction response may omit
  `ExpiryDateTimestamp`, so the expiry can be `null`. Callers must handle a `null`
  return value.
- Refreshed `guzzlehttp/*` and `matthiasmullie/scrapbook` in the lock file to versions that
  are free of PHP 8.4/8.5 deprecation notices (implicit nullable parameters, `curl_close()`).

### Fixed

- Creating a Worldline transaction no longer throws when the response omits
  `ExpiryDateTimestamp`.
