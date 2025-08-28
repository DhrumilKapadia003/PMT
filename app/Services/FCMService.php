<?php

// namespace App\Services;

// use Google\Client;
// use Kreait\Firebase\Factory;
// use Kreait\Firebase\Messaging\CloudMessage;
// use Google\Auth\CredentialsLoader;
// use Google\Auth\OAuth2;
// use Google\Auth\Credentials\InsecureCredentials;
// use Illuminate\Support\Facades\Log;
// use Kreait\Firebase\Messaging\Notification;
// use Google_Client;

// class FCMService
// {

//     function sendNotification($deviceToken, $title, $body, $data = [])
//     {
//         Log::info('Original data passed to sendNotification:', $data);

//         foreach ($data as $key => $value) {
//             if (is_array($value) || is_object($value)) {
//                 $data[$key] = json_encode($value);
//             }
//         }

//         if (empty($deviceToken)) {
//             Log::error('Device token is null or empty.');
//             return response()->json(['status' => false, 'message' => 'Device token is not assigned to the driver or the driver is not logged in.'], 400);
//         }

//         try {
//             $path = base_path('config/firebase_credentials.json');
//             Log::info('Firebase credentials loaded successfully: ' . $path);

//             $credentials = json_decode(file_get_contents($path), true);

//             $projectId = $credentials['project_id'];
//             Log::info('Firebase project ID: ' . $projectId);

//             $firebase = (new Factory)->withServiceAccount($path);
//             $messaging = $firebase->createMessaging();

//             // Trimming title and body
//             $trimmedTitle = mb_strimwidth($title, 0, 50, '...');
//             $trimmedBody = mb_strimwidth($body, 0, 150, '...');

//             $message = CloudMessage::withTarget('token', $deviceToken)
//                 ->withNotification(Notification::create($trimmedTitle, $trimmedBody))
//                 ->withData($data);

//             // Log the size of different parts of the message
//             $notificationPayloadSize = strlen(json_encode(['title' => $trimmedTitle, 'body' => $trimmedBody]));
//             $dataPayloadSize = strlen(json_encode($data));
//             $totalPayloadSize = strlen(json_encode($message->jsonSerialize()));

//             Log::info('Notification payload size: ' . $notificationPayloadSize . ' bytes');
//             Log::info('Data payload size: ' . $dataPayloadSize . ' bytes');
//             Log::info('Total payload size: ' . $totalPayloadSize . ' bytes');

//             // Send the message if the size is within the limit
//             if ($totalPayloadSize <= 4096) {
//                 Log::info('Sending message to token: ' . $deviceToken);
//                 $messaging->send($message);
//                 Log::info('Message sent successfully.');
//             } else {
//                 Log::error('Message payload size exceeds the limit');
//                 return response()->json(['status' => false, 'message' => 'Message payload size exceeds the limit'], 400);
//             }
//         } catch (MessagingException $e) {
//             Log::error("Messaging error sending push notification", [
//                 'error' => $e->getMessage(),
//                 'trace' => $e->getTraceAsString(),
//                 'response' => $e->getResponse()
//             ]);
//             return response()->json(['status' => false, 'message' => 'Messaging error sending push notification', 'error' => $e->getMessage()], 500);
//         } catch (FirebaseException $e) {
//             Log::error("Firebase error sending push notification", [
//                 'error' => $e->getMessage(),
//                 'trace' => $e->getTraceAsString(),
//             ]);
//             return response()->json(['status' => false, 'message' => 'Firebase error sending push notification', 'error' => $e->getMessage()], 500);
//         } catch (\Exception $e) {
//             Log::error("General error sending push notification", [
//                 'error' => $e->getMessage(),
//                 'trace' => $e->getTraceAsString(),
//             ]);
//             return response()->json(['status' => false, 'message' => 'General error sending push notification', 'error' => $e->getMessage()], 500);
//         }
//     }
// }




namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Exception\MessagingException;
use Kreait\Firebase\Exception\FirebaseException;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

/**
 * Firebase Cloud Messaging Service
 * 
 * This service handles sending push notifications to mobile devices
 * using Firebase Cloud Messaging (FCM). It manages message formatting,
 * payload size validation, and error handling for notification delivery.
 * 
 * @package App\Services
 * @author PMT Development Team
 * @version 1.0
 */
class FCMService
{
    /**
     * Send a push notification to a specific device
     * 
     * @param string $deviceToken The FCM device token for the target device
     * @param string $title The notification title (max 50 characters)
     * @param string $body The notification body (max 150 characters)
     * @param array $data Additional data payload to send with the notification
     * @return mixed Firebase response or error response
     */
    public function sendNotification($deviceToken, $title, $body, $data = [])
    {
        Log::info('Original data passed to sendNotification:', $data);

        foreach ($data as $key => $value) {
            if (is_array($value) || is_object($value)) {
                $data[$key] = json_encode($value);
            }
        }

        if (empty($deviceToken)) {
            Log::error('Device token is null or empty.');
            return response()->json(['status' => false, 'message' => 'Device token is not assigned to the driver or the driver is not logged in.'], 400);
        }

        try {
            $path = base_path('config/firebase_credentials.json');
            Log::info('Firebase credentials loaded successfully: ' . $path);

            $firebase = (new Factory)->withServiceAccount($path);
            $messaging = $firebase->createMessaging();

            $trimmedTitle = mb_strimwidth($title, 0, 50, '...');
            $trimmedBody = mb_strimwidth($body, 0, 150, '...');

            $message = CloudMessage::withTarget('token', $deviceToken)
                ->withNotification(Notification::create($trimmedTitle, $trimmedBody))
                ->withData($data);

            $totalPayloadSize = strlen(json_encode($message->jsonSerialize()));

            if ($totalPayloadSize <= 4096) {
                Log::info('Sending message to token: ' . $deviceToken);

                // ✅ Capture the FCM response
                $response = $messaging->send($message);
                // dd($response);
                Log::info('Message sent successfully.', ['response' => $response]);

                // ✅ Return the response
                return $response;
            } else {
                Log::error('Message payload size exceeds the limit');
                return response()->json(['status' => false, 'message' => 'Message payload size exceeds the limit'], 400);
            }
        } catch (MessagingException $e) {
            Log::error("Messaging error sending push notification", [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['status' => false, 'message' => 'Messaging error', 'error' => $e->getMessage()], 500);
        } catch (FirebaseException $e) {
            Log::error("Firebase error sending push notification", [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['status' => false, 'message' => 'Firebase error', 'error' => $e->getMessage()], 500);
        } catch (\Exception $e) {
            Log::error("General error sending push notification", [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['status' => false, 'message' => 'General error', 'error' => $e->getMessage()], 500);
        }
        // dd("asdfghjkl");
    }
}
