<?php

namespace App\Notifications;

use App\Http\Controllers\Api\NotificationController;
use App\Models\Property;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PropertyUpdated extends Notification {
    use Queueable;

    protected $property;
    protected $agent;

    /**
     * Create a new notification instance.
     *
     * @param Property $property
     * @param $agent
     */
    public function __construct(Property $property, $agent) {
        $this->property = $property;
        $this->agent    = $agent;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable) {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable) {
        //! Trigger push notification
        $notificationController = new NotificationController();
        $notificationController->sendNotifyMobile(
            $notifiable->id,
            'Property Updated',
            "The property '{$this->property->property_name}' you added to your wishlist has been updated.",
            ['property_id' => $this->property->id]
        );

        return [
            'message'       => "The property '{$this->property->property_name}' you added to your wishlist has been updated.",
            'property_id'   => $this->property->id,
            'property_name' => $this->property->property_name,
            'agent_name'    => $this->agent->name,
        ];
    }
}
