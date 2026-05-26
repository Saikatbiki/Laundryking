<?php

namespace App\Http\Helper;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Customer;
use App\Models\Notification;
use GuzzleHttp\Client as GuzzleClient;
use Google\Client as Google_Client;


class CommonHelper {
    /**
     * @param int $slug Slug
     * 
     * @return string
     */
    
	public static function imageupload($file,$path) {
        $fileNameWithExtension   = $file->getClientOriginalName();
        $fileName                = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
        $fileExtension           = $file->getClientOriginalExtension();
        $database_path           = $fileName . '-' . time() . '.' . $fileExtension;
        $path = public_path('/uploads/'.$path);
        $file-> move($path, $database_path);
        $image = $database_path;
        return $image;
	}

    //image is null default image
	public static function file_exists_path($file) {
        if (!file_exists($file) || !is_file($file)) {
            $file = asset('uploads/customer/avatar-370-456322.png');
        }
        return asset($file);
	}
    
    //Our recursive function.
    public static function myrefercode(){
        //Print out the number.
        //$permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $permitted_chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $num = substr(str_shuffle($permitted_chars), 0, 6);
        $exist = Customer::where('refer_code', $num)->count();
        //If the number is exists.
        if ($exist == 0) {
            return $num;
        } else {
            //Call the function again. Generate another number.
            return static::myrefercode();
        }
    }

    //----------------------- Push Notification -----------------//
    // public static function push_notification($title, $body, $user_type, $image,$customer_id, $data = array())
    // {
	// 	if($customer_id){
	// 		$notification = [
	// 			'customer_id'=> $customer_id,
	// 			'title'      => $title,
	// 			'body' 		 => $body,
	// 			'user_type' => $user_type,
    //             'data'       => json_encode($data),
	// 			'created_at' => date('Y-m-d H:i:s'),
	// 			'updated_at' => date('Y-m-d H:i:s')
	// 		];

	// 		Notification::create($notification);
	// 		$DEVICE_TOKEN = Customer::select('device_token')->where('id', $customer_id)->whereNotNull('device_token')->get();
	// 	} else {
    //     	$DEVICE_TOKEN = Customer::select('device_token')->whereNotNull('device_token')->get();
	// 	}
        
	// 	if ($DEVICE_TOKEN) {
    //         foreach ($DEVICE_TOKEN as $DT) {
    //             $json_data = array(
    //                 "to" => $DT->device_token,
    //                 "content_available" => true,
    //                 "mutable_content" => true,
    //                 "priority" => "high",
    //                 "notification" => array(
    //                     "title" => $title,
    //                     "body" => $body,
    //                     'icon'  => 'ic_launcher_foreground',
    //                     "image" => $image,
    //                     //'message_icon' => base_url() . "assets/front/images/home_logo.png",
    //                     //"click_action" => "https://mridayaitservices.com/demo/qcharge",
    //                 ),
    //                 "data" => $data
    //             );

    //             $data = json_encode($json_data);
    //             $url = 'https://fcm.googleapis.com/fcm/send';
    //             $server_key = 'AAAAkVaHXho:APA91bHuYn7biORAghd_DJ6WZMDexgUOK_okxIKTDLlCrRkiWneJg0YgMNIpW6yqshj43i92se1QMSTUXSw5XjWM_Cf86-O-nQaImDb_OQMDCgrDqTz0ZtuvlOFQJI1nuvCq9ZOfkbm-'; 
    //             $headers = array(
    //                 'Content-Type:application/json',
    //                 'Authorization:key=' . $server_key
    //             );
    //             $ch = curl_init();
    //             curl_setopt($ch, CURLOPT_URL, $url);
    //             curl_setopt($ch, CURLOPT_POST, true);
    //             curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    //             curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //             curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    //             curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //             curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    //             $result = curl_exec($ch);
    //             if ($result === FALSE) {
    //                 die('Oops! FCM Send Error: ' . curl_error($ch));
    //             } else {
    //             }
    //             curl_close($ch);
    //         }
    //     }
    // }


    public static function push_notification($title, $body, $user_type, $image, $customer_id, $data = array())
    {

        $notificationArray = array_map(function($value) {
            return is_int($value) ? (string)$value : $value;
        }, $data);

        $DEVICE_TOKEN = null;

        if ($customer_id) {
            // Insert Notification
            $notification = [
                'customer_id' => $customer_id,
                'title'       => $title,
                'body'        => $body,
                'user_type'   => $user_type,
                'data'        => json_encode($data),
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s')
            ];

            Notification::create($notification);

            $DEVICE_TOKEN = Customer::select('device_token')->where('id', $customer_id)->whereNotNull('device_token')->get();
        } else {
            $DEVICE_TOKEN = Customer::select('device_token')->whereNotNull('device_token')->get();
        }

        if ($DEVICE_TOKEN) {
            foreach ($DEVICE_TOKEN as $DT) {
                // Build the FCM message payload
                $json_data = [
                    "message" => [
                        "token" => $DT->device_token,
                        "notification" => [
                            "title" => $title,
                            "body"  => $body,
                            // 'icon'  => 'ic_launcher_foreground',
                            "image" => $image,
                        ],
                        "data" => $notificationArray,
                        "android" => [
                            "priority" => "high"
                        ],
                    ]
                ];

                // Convert message to JSON format
                $notificationArray = json_encode($json_data);

                // Send the notification
                $result = self::sendFcmNotification($notificationArray);
                
                if ($result === FALSE) {
                    die('Oops! FCM Send Error.');
                }
            }
        }
    }

    private static function sendFcmNotification($data)
    {
        
        // Use the Google API client to authenticate
        $googleClient = new Google_Client();
        $googleClient->setAuthConfig(storage_path(env('GOOGLE_APPLICATION_CREDENTIALS')));
       

        $googleClient->addScope('https://www.googleapis.com/auth/firebase.messaging');


        $projectId = env('FCM_PROJECT_ID');
        // Get the access token
        $accessToken = $googleClient->fetchAccessTokenWithAssertion()['access_token'];

        // Firebase HTTP v1 API URL (replace with your project ID)
        $url = 'https://fcm.googleapis.com/v1/projects/'.$projectId.'/messages:send';

        // Send the request with Guzzle
        $client = new GuzzleClient();

        $response = $client->post($url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ],
            'body' => $data,
        ]);

        return $response->getStatusCode() === 200;
    }


    //----------------------- End Push Notification -------------//
    
    //Date format change
    public static function Dateformat($date){
        return date('d M Y, g.i A', strtotime($date));
    }
}

