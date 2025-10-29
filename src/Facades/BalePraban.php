<?php

namespace Paparee\BalePraban\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Paparee\BalePraban\BalePraban
 */
class BalePraban extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Paparee\BalePraban\BalePraban::class;
    }
}
