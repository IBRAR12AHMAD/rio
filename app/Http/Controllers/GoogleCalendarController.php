<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleCalendarService;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Google_Service_Calendar_EventDateTime;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\MeetingScheduled;
use App\Models\MeetingCreate;
use Illuminate\Support\Facades\Auth;


class GoogleCalendarController extends Controller
{
    protected $calendar;

    public function __construct(GoogleCalendarService $calendar)
    {
        $this->calendar = $calendar;
    }

    public function login()
    {
        $client = $this->calendar->getClient();
        $authUrl = $client->createAuthUrl();
        return redirect()->away($authUrl);
    }

    public function callback(Request $request)
    {
        try {
            $this->calendar->authenticate($request->get('code'));
            return redirect()->route('managestudentprofile')->with('success', 'Google account connected successfully!');
        } catch (\Exception $e) {
            return redirect()->route('managestudentprofile')->with('error', $e->getMessage());
        }
    }

    public function events()
    {
        $events = $this->calendar->listEvents();
        return view('calendar.events', compact('events'));
    }

    // public function createMeeting(Request $request)
    // {
    //     try {
    //         if (!session()->has('google_access_token')) {
    //             return redirect()->route('google.login')->with('error', 'Please connect your Google Calendar first.');
    //         }

    //         $this->calendar->setAccessToken(session('google_access_token'));

    //         $title = $request->input('title');
    //         $startDateTime = Carbon::parse($request->input('start_time'))->toIso8601String();
    //         $endDateTime = Carbon::parse($request->input('end_time'))->toIso8601String();
    //         $attendeeEmail = $request->input('student_email');

    //         $event = new Google_Service_Calendar_Event([
    //             'summary' => $title,
    //             'start' => new Google_Service_Calendar_EventDateTime([
    //                 'dateTime' => $startDateTime,
    //                 'timeZone' => 'Asia/Karachi',
    //             ]),
    //             'end' => new Google_Service_Calendar_EventDateTime([
    //                 'dateTime' => $endDateTime,
    //                 'timeZone' => 'Asia/Karachi',
    //             ]),
    //             'attendees' => [
    //                 ['email' => $attendeeEmail],
    //             ],
    //             'conferenceData' => [
    //                 'createRequest' => [
    //                     'requestId' => uniqid(),
    //                     'conferenceSolutionKey' => [
    //                         'type' => 'hangoutsMeet'
    //                     ],
    //                 ]
    //             ]
    //         ]);

    //         $service = new Google_Service_Calendar($this->calendar->getClient());
    //         $createdEvent = $service->events->insert('primary', $event, ['conferenceDataVersion' => 1]);

    //         // Send email (optional)
    //         Mail::to($attendeeEmail)->send(new MeetingScheduled($createdEvent));

    //         return redirect()->route('managestudentprofile')->with('success', 'Interview has been successfully scheduled!');

    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'Failed to schedule meeting: ' . $e->getMessage());
    //     }
    // }

    public function createMeeting(Request $request, $id)
    {
        try {
            if (!session()->has('google_access_token')) {
                return redirect()->route('google.login')->with('error', 'Please connect your Google Calendar first.');
            }

            $this->calendar->setAccessToken(session('google_access_token'));

            $title          = $request->input('meeting_title');
            $startDateTime  = Carbon::parse($request->input('start_time'))->toIso8601String();
            $endDateTime    = Carbon::parse($request->input('end_time'))->toIso8601String();
            $studentEmail   = $request->input('student_email');
            $interviewer    = $request->input('interviewer_email');

            $event = new Google_Service_Calendar_Event([
                'summary' => $title,
                'organizer' => [
                    'email' => $interviewer
                ],
                'start' => new Google_Service_Calendar_EventDateTime([
                    'dateTime' => $startDateTime,
                    'timeZone' => 'Asia/Karachi',
                ]),
                'end' => new Google_Service_Calendar_EventDateTime([
                    'dateTime' => $endDateTime,
                    'timeZone' => 'Asia/Karachi',
                ]),
                'attendees' => [
                    ['email' => $studentEmail],
                ],
                'conferenceData' => [
                    'createRequest' => [
                        'requestId' => uniqid(),
                        'conferenceSolutionKey' => [
                            'type' => 'hangoutsMeet'
                        ],
                    ]
                ]
            ]);

            $service = new Google_Service_Calendar($this->calendar->getClient());
            $createdEvent = $service->events->insert('primary', $event, ['conferenceDataVersion' => 1]);

            MeetingCreate::create([
                'meeting_title'          => $title,
                'student_application_id' => $id,
                'exam_created_id'        => Auth::user()->id,
                'interviewer_email'      => $interviewer,
                'student_email'          => $studentEmail,
                'start_time'             => $request->input('start_time'),
                'end_time'               => $request->input('end_time'),
                'google_event_id'        => $createdEvent->id,
                'google_meet_link'       => $createdEvent->hangoutLink ?? null,
            ]);

            // Send to Student (guest)
            Mail::to($studentEmail)->send(new MeetingScheduled($createdEvent, 'student'));

            // Send to Interviewer (organizer)
            Mail::to($interviewer)->send(new MeetingScheduled($createdEvent, 'interviewer'));

            return redirect()->route('managestudentprofile')->with('success', 'Interview has been successfully scheduled!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to schedule meeting: ' . $e->getMessage());
        }
    }

}