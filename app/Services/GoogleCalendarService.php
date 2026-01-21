<?php

namespace App\Services;

use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Google_Service_Calendar_EventDateTime;

class GoogleCalendarService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Google_Client();

        $this->client->setApplicationName(config('app.name'));
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect'));

        $this->client->setScopes([
            'https://www.googleapis.com/auth/calendar',
            'https://www.googleapis.com/auth/calendar.events'
        ]);

        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');
        $this->client->setIncludeGrantedScopes(true);

        if (session()->has('google_access_token')) {
            $this->setAccessToken(session('google_access_token'));
        }
    }

    public function setAccessToken($token)
    {
        $this->client->setAccessToken($token);

        if ($this->client->isAccessTokenExpired()) {
            $refreshToken = $this->client->getRefreshToken();
            if (!$refreshToken) {
                session()->forget('google_access_token');
                throw new \Exception('Session expired - please reconnect your Google account.');
            }

            $newToken = $this->client->fetchAccessTokenWithRefreshToken($refreshToken);
            session(['google_access_token' => $newToken]);
        }
    }

    public function getClient()
    {
        return $this->client;
    }

    public function authenticate($code)
    {
        $token = $this->client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            throw new \Exception('Failed to authenticate: ' . $token['error']);
        }

        session(['google_access_token' => $token]);
    }

    public function listEvents($calendarId = 'primary')
    {
        $service = new Google_Service_Calendar($this->client);
        return $service->events->listEvents($calendarId)->getItems();
    }
}
