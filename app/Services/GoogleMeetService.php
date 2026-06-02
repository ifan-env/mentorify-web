<?php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;
use Google\Service\Calendar\ConferenceData;
use Google\Service\Calendar\CreateConferenceRequest;

class GoogleMeetService
{
    protected Calendar $calendar;

    public function __construct()
    {
        $client = new Client();

        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));

        $client->refreshToken(
            config('services.google.refresh_token')
        );

        $this->calendar = new Calendar($client);
    }

    public function createMeeting(
        string $title,
        string $date,
        string $startTime,
        string $endTime
    ): string {

        $event = new Event([
            'summary' => $title,
            'start' => [
                'dateTime' => "{$date}T{$startTime}",
                'timeZone' => 'Asia/Jakarta',
            ],
            'end' => [
                'dateTime' => "{$date}T{$endTime}",
                'timeZone' => 'Asia/Jakarta',
            ],
        ]);

        $conferenceRequest = new CreateConferenceRequest([
            'requestId' => uniqid(),
        ]);

        $conferenceData = new ConferenceData();
        $conferenceData->setCreateRequest(
            $conferenceRequest
        );

        $event->setConferenceData(
            $conferenceData
        );

        $createdEvent = $this->calendar->events->insert(
            'primary',
            $event,
            [
                'conferenceDataVersion' => 1
            ]
        );

        return $createdEvent
            ->getConferenceData()
            ->getEntryPoints()[0]
            ->getUri();
    }
}