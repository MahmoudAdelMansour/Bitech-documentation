<?php

namespace App\Domains\Documentation\Observer;

use App\Domains\Documentation\Mail\SubscriptionWarningMail;
use App\Domains\Documentation\Models\Subscribe;
use Illuminate\Support\Facades\Mail;

class SubScripbeObserver
{
    public function updated(Subscribe $subscribe)
    {
        if ($subscribe->wasChanged('remaining') && $subscribe->remaining == 5) {
            $developer = $subscribe->developer;
            if ($developer && $developer->email) {
                Mail::to($developer->email)->send(new SubscriptionWarningMail($developer));
            }
        }
    }
}
