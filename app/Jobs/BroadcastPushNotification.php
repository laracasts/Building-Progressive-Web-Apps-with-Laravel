<?php

namespace App\Jobs;

use App\Services\PushNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class BroadcastPushNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $payload, public ?string $segment = null)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(PushNotificationService $notifier): void
    {
        // $scope = null;

        // if ($this->segment === 'pumpers') {
        //     $scope = function($query) {
        //         $query->whereHas('user', function($q) {
        //             $q->where('role', 'pumper')
        //         });
        //     };
        // }
        
        $notifier->sendToAllSubscribers($this->payload /*, $scope */);
    }
}
