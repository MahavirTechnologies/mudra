<?php

namespace Mahavirtech\Mudra\Models\Concerns;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

trait HasMudraFactory
{
    use HasFactory;

    protected static function newFactory(): Factory
    {
        $factory = 'Mahavirtech\\Mudra\\Database\\Factories\\'.class_basename(static::class).'Factory';

        return $factory::new();
    }
}
