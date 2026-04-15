<?php

namespace Tudorcrisan1231\FilamentForge\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Tudorcrisan1231\FilamentForge\FilamentForge
 */
class FilamentForge extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Tudorcrisan1231\FilamentForge\FilamentForge::class;
    }
}
