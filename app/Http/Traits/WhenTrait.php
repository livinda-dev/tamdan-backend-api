<?php

namespace App\Http\Traits;

trait WhenTrait
{
    public function scopeWhenWhere($query, $key, $value): void
    {
        if(!isset($value)) {
            return;
        }

        $query->where($key, $value);
    }

    public function scopeWhenWhereOrArray($query, $key, $value): void
    {
        if(!isset($value)) {
            return;
        }

        if(is_array($value)) {
            $query->whereIn($key, $value);
        }

        $query->where($key, $value);
    }

    public function scopeWhenWhereDate($query, $key, $comparison, $value): void
    {
        if(!isset($value)) {
            return;
        }

        $query->whereDate($key, $comparison, $value);
    }

    public function scopeWhenWhereIn($query, $when, $key, $values = []): void
    {
        if(!$when) {
            return;
        }

        $query->whereIn($key, $values);
    }

    public function scopeWhenWhereNullOrNot($q, $key, $value): void
    {
        if(!isset($value)) {
            return;
        }

        if($value) {
            $q->where($key, '<>', null);
        } else {
            $q->whereNull($key);
        }
    }
}
