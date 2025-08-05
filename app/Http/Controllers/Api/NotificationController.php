<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\FirebaseToken;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class NotificationController extends Controller {
    /**
     * Get all notifications for the authenticated user.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function GetNotifications(Request $request): JsonResponse {
        try {
            $user = auth()->user();

            if (!$user) {
                return Helper::jsonResponse(false, 'Unauthorized', 401);
            }

            //* Fetch the notifications
            $notifications = $user->notifications()->orderBy('created_at', 'desc')->get();

            return Helper::jsonResponse(true, 'Notifications Retrieved Successfully', 200, NotificationResource::collection($notifications));
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'An error occurred while retrieving notifications', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Mark a notification as read.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function MarkAsRead(Request $request): JsonResponse {
        try {
            $request->validate([
                'notification_id' => 'required|uuid',
            ]);

            //* Get the authenticated user
            $user = Auth::user();

            //! Find the notification based on ID and user
            $notification = $user->notifications()
                ->where('id', $request->notification_id)
                ->first();

            //? If the notification doesn't exist, return a 404 error
            if (!$notification) {
                return Helper::jsonResponse(false, 'Notification not found', 404);
            }

            //* Mark the notification as read
            $notification->markAsRead();

            //! Return success response
            return Helper::jsonResponse(true, 'Notification marked as read', 200);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to mark notification as read', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Send push notification to mobile devices.
     *
     * @param int $user_id
     * @param string $title
     * @param string $body
     * @param array $data
     */
    public function sendNotifyMobile($user_id, $title, $body, $data = []): void {
        try {
            //* Load Firebase with the correct credentials
            $factory   = (new Factory)->withServiceAccount(storage_path('app/firebase-auth.json'));
            $messaging = $factory->createMessaging();

            //! Retrieve user's Firebase tokens
            $tokens = FirebaseToken::where('user_id', $user_id)
                ->pluck('token')
                ->toArray();

            if (empty($tokens)) {
                Log::info('No active Firebase tokens found for user ID: ' . $user_id);
                return;
            }

            //* Create the notification payload
            $notification = Notification::create($title, $body);
            $message      = CloudMessage::new ()
                ->withNotification($notification)
                ->withData($data);

            //! Send the notification to all the user's tokens
            foreach ($tokens as $token) {
                $messaging->send($message->withChangedTarget('token', $token));
            }

            Log::info('Push notification sent successfully to user ID: ' . $user_id);
        } catch (Exception $e) {
            Log::error('Failed to send push notification: ' . $e->getMessage());
        }
    }
}
