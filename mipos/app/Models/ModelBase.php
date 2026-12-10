<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use LogicException;

abstract class ModelBase extends Model
{
    use SoftDeletes {
        runSoftDelete as private runLaravelSoftDelete;
    }

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            $model->created_by = self::actorId();
            $model->updated_by = null;
            $model->deleted_by = null;
            $model->deleted_at = null;
        });

        static::updating(function (self $model): void {
            $model->updated_by = self::actorId();
        });

        static::forceDeleting(function (): never {
            throw new LogicException('Solo se permite el borrado suave.');
        });

        static::restoring(function (self $model): void {
            self::actorId();
            $model->deleted_by = null;
        });
    }

    protected function runSoftDelete(): void
    {
        $actor = self::actorId();

        $this->getConnection()->transaction(function () use ($actor): void {
            $this->setKeysForSaveQuery($this->newModelQuery())
                ->update(['deleted_by' => $actor]);

            $this->deleted_by = $actor;
            $this->syncOriginalAttribute('deleted_by');

            // Laravel actualiza deleted_at y conserva sus eventos de borrado suave.
            $this->runLaravelSoftDelete();
        });
    }

    private static function actorId(): int
    {
        return (int) (Auth::id() ?? throw new LogicException('Se requiere un usuario autenticado para auditar.'));
    }
}
