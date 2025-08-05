<?php

namespace App\Notifications;

use App\Http\Controllers\Api\NotificationController;
use App\Models\User;
use App\Models\Valuation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ValuationCreated extends Notification {
    use Queueable;

    protected $user;
    protected $valuation;

    /**
     * Create a new notification instance.
     *
     * @param User $user
     * @param Valuation $valuation
     */
    public function __construct(User $user, Valuation $valuation) {
        $this->user      = $user;
        $this->valuation = $valuation;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable): array {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable): array {
        //! Trigger push notification
        $notificationController = new NotificationController();
        $notificationController->sendNotifyMobile(
            $this->valuation->user_id,
            'New Valuation Created',
            "{$this->user->name} has created a new valuation.",
            ['valuation_id' => $this->valuation->id]
        );

        return [
            'message'        => "{$this->user->name} has created a new valuation.",
            'user_id'        => $this->user->id,
            'user_name'      => $this->user->name,
            'user_avatar'    => $this->user->avatar,
            'valuation_id'   => $this->valuation->id,
            'valuation_name' => $this->valuation->name,
        ];
    }
}
