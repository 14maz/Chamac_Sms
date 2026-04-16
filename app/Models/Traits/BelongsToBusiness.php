<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToBusiness
{
    protected static function bootBelongsToBusiness(): void
    {
        static::addGlobalScope('business', function (Builder $builder) {
            if (app()->bound('currentBusiness')) {
                $builder->where($builder->getModel()->getTable() . '.business_id', app('currentBusiness')->id);
            }
        });

        static::creating(function (Model $model): void {
            if (app()->bound('currentBusiness') && empty($model->business_id)) {
                $model->business_id = app('currentBusiness')->id;
            }
        });
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Business::class);
    }
}
