<?php

namespace App\Http\Controllers\api\v1;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Http\Services\NotificationService;
use Illuminate\Http\Response;
use App\Http\Requests\NotificationRequest;

// ===== For Firebase Auth =====
use Firebase\JWT\JWT;
use GuzzleHttp\Client;
use Google\Auth\OAuth2;
use Google\Auth\CredentialsLoader;



class NotificationController extends Controller
{

    protected $notificationService;
    protected $projectId;
    protected $keyFile;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
        // Set your Firebase project ID and path to your service account key file
        $this->projectId = 'sample-1280c'; // replace with your actual Firebase project ID
        $this->keyFile = storage_path('firebase/sample-1280c-firebase-adminsdk.json'); // replace with the path to your service account key
    }

    public function send()
    // public function send($data_notification, $deviceToken)
    {
        // Get OAuth2 token using service account credentials
        $token = $this->getAccessToken();

        // Define the device token and notification payload
        $deviceToken = 'dZhfGIy5R_2G6NFuRTemH_:APA91bFqXmz57bMUS7JDRCLOVcZjxNsyEFf25ALCtxckMiFo6a0XJePfXSpeEEshxtpsTel_LcO752VYNeGcvtGbUWx66LlYpcZ_L7_H5_jt2WtV_swXnKE'; // replace with the actual device token
        // $deviceToken = $data_notification['device_id'];

        // Notification payload
        $notification = [
            'message' => [
                'token' => $deviceToken,
                // 'notification' => $data_notification,
                'notification' => [
                    'title' => 'Test Notification',
                    'body' => 'This is a test notification sent from Laravel!'
                ],
                // 'data' => [
                //     'key' => 'value' // optional data payload
                // ]
            ]
        ];

        // Send the notification using the FCM HTTP v1 API
        $client = new Client();
        $response = $client->post("https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send", [
            'headers' => [
                'Authorization' => "Bearer {$token}",
                'Content-Type' => 'application/json',
            ],
            'json' => $notification
        ]);

        return $response->getBody()->getContents();
    }

    /**
     * Obtain OAuth 2.0 token for Firebase API access
     */
    private function getAccessToken()
    {
        $credentials = json_decode(file_get_contents($this->keyFile), true);

        $client = new OAuth2([
            'audience' => 'https://oauth2.googleapis.com/token',
            'issuer' => $credentials['client_email'],
            'signingKey' => $credentials['private_key'],
            'tokenCredentialUri' => 'https://oauth2.googleapis.com/token',
            'additionalClaims' => [
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            ],
            'signingAlgorithm' => 'RS256', // Specify the signing algorithm
        ]);

        $client->setTokenCredentialUri(CredentialsLoader::TOKEN_CREDENTIAL_URI);
        $client->fetchAuthToken();

        return $client->getAccessToken();
    }

    public function sendNotification(Request $request)
    {
        // Convert the surveyor_ids to an array
        $surveyorIds = explode(',', $request->surveyor_id);

        try {
            // Find the survey record
            $survey = Survey::find($request->survey_id);

            foreach ($surveyorIds as $id) {
                $surveyorID = (int)$id;

                // Find the user in a secondary database connection
                $surveyor = Surveyors::find($surveyorID); // Make sure this exists, you were using it before
                $user = DB::connection('mysql2')->table('users')->where('id', $surveyor->user_id)->first();

                if ($user && $user->device_id) {
                    // Prepare notification data
                    $data_notification = [
                        'title' => 'Survey Assigned: ' . $survey->reference_no,
                        'body' => 'New Survey: ' . $survey->reference_no . ' is assigned to ' . $surveyor->name
                    ];

                    try {
                        // Send push notification
                        $notification = new NotificationController();
                        $notification->send($data_notification, $user->device_id);
                    } catch (Exception $e) {
                        // Log the error but continue with the next iteration
                        Log::error('Failed to send notification to user: ' . $user->id . ' - ' . $e->getMessage());
                        continue; // Continue to the next iteration of the loop
                    }
                }
            }

            return response()->json([
                'message' => 'Surveyor(s) Assigned Successfully',
                'message_code' => 0,
                'error' => false,
                'success' => true,
                'status_code' => 201
            ], Response::HTTP_CREATED);

        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'success' => false,
                'status_code' => 500
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // Get all notifications
    public function index(Request $request)
    {
        $notifications = $this->notificationService->index($request);

        // return response()->json($notifications);
        return $notifications;
    }

    // Create a new notification
    public function store(NotificationRequest $request)
    {

        $responseData = $this->notificationService->create($request);

        // return response()->json($responseData, Response::HTTP_CREATED);
        return $responseData;
    }



    // Get a single notification
    public function show($id)
    {
        $responseData = $this->notificationService->show($id);

        // return response()->json($responseData);
        return $responseData;
    }


    // Update a notification
    public function update(NotificationRequest $request, $id)
    {
        $responseData = $this->notificationService->update($request, $id);

        // return response()->json($responseData);
        return $responseData;
    }




    // Delete a notification
    public function destroy($id)
    {
        $responseData = $this->notificationService->destroy($id);

        // return response()->json($responseData);
        return $responseData;
    }
}
