<?php

namespace App\Domains\Documentation\Observer;

use App\Domains\Documentation\Models\Subscribe;
use App\Domains\User\Models\Developer;

class DeveloperObserver
{

    public function created(Developer $developer): void
    {
        if ($developer->package_id)
        {
            Subscribe::create([
                'developer_id' => $developer->id,
                'package_id' => $developer->package_id,
                'start' => now(),
                'end' => now()->addMonth(),
                'remaining' => $developer->package->limited,
            ]);
        }

    }

    public function updated(Developer $developer): void
    {
        if ($developer->isDirty('package_id')) {
            $subscribe = Subscribe::where('developer_id', $developer->id)->first();

            if ($subscribe) {
                $subscribe->update([
                    'package_id' => $developer->package_id,
                    'start'      => now(),
                    'end'        => now()->addMonth(),
                    'remaining' => $developer->package->limited,
                ]);
            } else {
                Subscribe::create([
                    'developer_id' => $developer->id,
                    'package_id'   => $developer->package_id,
                    'start'        => now(),
                    'end'          => now()->addMonth(),
                    'remaining' => $developer->package->limited,
                ]);
            }
        }
    }

}
