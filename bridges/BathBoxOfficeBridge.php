<?php

class BathBoxOfficeBridge extends ICalBridge\BridgeAbstract
{

    const NAME = 'Bath Box Office';
    const URI = 'https://bathboxoffice.org.uk/';
    const DESCRIPTION = 'Bath Box Office Events';
    const MAINTAINER = 'simon816';
    const PARAMETERS = [
        '' => [
            'exclude' => [
                'name' => 'Exclude',
                'type' => 'text',
            ],
        ],
    ];

    public function collectData()
    {
        $exclude = $this->getInput('exclude');
        if (!empty($exclude)) {
            $exclude = array_fill_keys(explode(',', $exclude), true);
        } else {
            $exclude = [];
        }
        $this->events = [];
        // n.b. JSON object is structured for FullCalendar consumption: https://fullcalendar.io/docs/events-json-feed
        $events = json_decode(getContents(self::URI . "api/calendar/spektrix/", [], [
            CURLOPT_POST => 1,
            CURLOPT_POSTFIELDS => 'start=' . gmdate('Y-m-d'),
        ]));
        foreach ($events as $event) {
            if (array_key_exists($event->title, $exclude)) {
                continue;
            }
            $this->events[] = [
                'summary' => $event->title,
                'description' => $event->url,
                'startTime' => strtotime($event->start),
            ];
        }
    }

}
