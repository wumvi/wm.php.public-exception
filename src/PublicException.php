<?php
declare(strict_types=1);

namespace Wumvi\PublicException;

class PublicException extends \Exception
{
    public function __construct(
        public readonly string $publicMsg,
        string $privateMsg = '',
        int $code = 0,
        \Throwable|null $previous = null
    ) {
        parent::__construct($privateMsg, $code, $previous);
    }
}