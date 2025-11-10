<?php

namespace App\Observers;

use App\Models\Interview;

class InterviewObserver
{
    /**
     * Handle the Interview "created" event.
     */
    public function created(Interview $interview): void
    {
        //
    }

    /**
     * Handle the Interview "updated" event.
     */
    public function updated(Interview $interview): void
    {
        //
    }

    /**
     * Handle the Interview "deleted" event.
     */
    public function deleted(Interview $interview): void
    {
        //
    }

    /**
     * Handle the Interview "restored" event.
     */
    public function restored(Interview $interview): void
    {
        //
    }

    /**
     * Handle the Interview "force deleted" event.
     */
    public function forceDeleted(Interview $interview): void
    {
        //
    }
}
