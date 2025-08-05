<?php

namespace App\Notifications;

use App\Http\Controllers\Api\NotificationController;
use App\Models\Property;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PropertyAddedToWishlist extends Notification {
    use Queueable;

    protected $user;
    protected $property;

    /**
     * Create a new notification instance.
     *
     * @param User $user
     * @param Property $property
     */
    public function __construct(User $user, Property $property) {
        $this->user     = $user;
        $this->property = $property;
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
            'Property Added to Wishlist',
            "{$this->user->name} added your property to their wishlist.",
            ['property_id' => $this->property->id]
        );

        return [
            'message'         => "{$this->user->name} has added this property to their favorite list.",
            'user_id'         => $this->user->id,
            'user_name'       => $this->user->name,
            'user_avatar'     => $this->user->avatar,
            'property_id'     => $this->property->id,
            'property_title'  => $this->property->property_name,
            'property_images' => $this->getPropertyImages($this->property),
        ];
    }

    /**
     * Get the first 3 images of the property or null if no images available.
     *
     * @param Property $property
     * @return array|null
     */
    private function getPropertyImages(Property $property): ?array {
        $images = $property->photoGalleries->pluck('image')->take(3)->toArray();
        return count($images) ? $images : null;
    }
}
