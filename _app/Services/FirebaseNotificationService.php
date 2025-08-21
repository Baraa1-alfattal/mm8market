<?php

namespace App\Services;

use Google_Client;

class FirebaseNotificationService
{
    public function getGoogleAccessToken()
    {
        $credentialsFilePath = storage_path('app/techno-notifications-firebase-adminsdk-65bzt-8c314b9b07.json'); // replace with actual path
        $client = new Google_Client();
        $client->setAuthConfig($credentialsFilePath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->refreshTokenWithAssertion(); // Generate the token
        $token = $client->getAccessToken();
        return $token['access_token'];
    }


}
