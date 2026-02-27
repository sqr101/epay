<?php
namespace App\Helpers;

use App\Models\ApplicationType;
use Illuminate\Support\Facades\DB;

class ApplicationTypeCounterHelper
{
    /**
     * Increment the counter of an ApplicationType row safely.
     *
     * NOTE: lockForUpdate requires a transaction context to be effective.
     * If no outer transaction is present, we start one here.
     *
     * @param  int  $applicationTypeId
     * @return \App\Models\ApplicationType
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     * @throws \Throwable on DB errors
     */
    public static function incrementCounter(int $applicationTypeId): ApplicationType
    {
        return DB::transaction(function () use ($applicationTypeId) {
            $applicationType = ApplicationType::query()
                ->where('id', $applicationTypeId)
                ->lockForUpdate() // row-level lock within the transaction
                ->firstOrFail();

            $applicationType->increment('counter'); // atomic increment
            $applicationType->refresh();            // reload updated value

            return $applicationType;
        });
    }
}
