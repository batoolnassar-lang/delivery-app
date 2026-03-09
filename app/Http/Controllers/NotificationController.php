<?php

// namespace App\Http\Controllers;

// use App\Services\FcmService;
// use Illuminate\Http\Request;

// class NotificationController extends Controller
// {
//     protected $fcmService;

//     public function __construct(FcmService $fcmService)
//     {
//         $this->fcmService = $fcmService;
//     }

//     public function sendNotification(Request $request)
//     {
//         $deviceToken = $request->input('device_token');
//         $title = $request->input('title');
//         $body = $request->input('body');
//         $data = $request->input('data', []);

//         try {
//             $response = $this->fcmService->sendNotification($deviceToken, $title, $body, $data);
//             return response()->json(['success' => true, 'response' => $response]);
//         } catch (\Exception $e) {
//             return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
//         }
//     }
// }


namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function getUserNotifications()
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized user',
            ]);
        }
        $notifications = $user->notifications;
        return response()->json([
            'status' => 200,
            'message' => 'Notifications retrieved successfully',
            'notifications' => $notifications,
        ]);
    }
}
