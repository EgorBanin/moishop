<?php declare(strict_types=1);

namespace app;

class Exception extends \Exception
{
    public const int CODE_ROUTE_NOT_FOUND = 404;
    public const int CODE_FACTORY_NOT_FOUND = 1;
    public const int CODE_FACTORY_OUTSIDE_DIR = 2;
}
