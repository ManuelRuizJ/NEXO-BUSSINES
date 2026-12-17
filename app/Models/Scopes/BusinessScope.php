<?php

namespace App\Models\Scopes;

use App\Support\CurrentBusiness;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use RuntimeException;

class BusinessScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $current = app(CurrentBusiness::class);

        if (! $current->check()) {
            throw new RuntimeException('No hay un negocio activo en el contexto actual.');
        }

        $builder->where($model->getTable().'.business_id', $current->id());
    }
}
