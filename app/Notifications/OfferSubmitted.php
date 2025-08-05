<?php

namespace App\Notifications;

use App\Http\Controllers\Api\NotificationController;
use App\Models\Property;
use App\Models\PropertyOffer;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OfferSubmitted extends Notification {
    use Queueable;

    protected $user;
    protected $property;
    protected $offer;

    /**
     * Create a new notification instance.
     *
     * @param User $user
     * @param Property $property
     * @param PropertyOffer $offer
     */
    public function __construct(User $user, Property $property, PropertyOffer $offer) {
        $this->user     = $user;
        $this->property = $property;
        $this->offer    = $offer;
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
            $this->property->user_id,
            'New Offer Submitted',
            "{$this->user->name} has submitted an offer for the property {$this->property->property_name}.",
            ['property_id' => $this->property->id, 'offer_id' => $this->offer->id]
        );

        return [
            'message'       => "{$this->user->name} has submitted an offer for the property {$this->property->property_name}.",
            'user_id'       => $this->user->id,
            'user_name'     => $this->user->name,
            'property_id'   => $this->property->id,
            'property_name' => $this->property->property_name,
            'offer_id'      => $this->offer->id,
            'offer_amount'  => $this->offer->offer_amount,
            'about_me'      => $this->offer->about_me,
            'conditions'    => $this->offer->conditions,
        ];
    }
}
