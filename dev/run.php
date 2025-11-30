<?php
declare(strict_types=1);

include __DIR__ . '/../vendor/autoload.php';

class MyException extends \Wumvi\PublicException\PublicException
{

}

$ex = new MyException('public-msg', 'private-msg', 10);
echo $ex->publicMsg, ' ', $ex->getMessage(), ' ', $ex->getCode(), PHP_EOL;
