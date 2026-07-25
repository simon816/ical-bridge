<?php

/**
 * Implementation based on https://bristolbotbuilders.com/events/
 */
class RobotCombatEventsBridge extends ICalBridge\BridgeAbstract
{
    const NAME = 'Robot Combat Events';
    const URI = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vTqPpSf4zfiuyp3jkrwrzLt1nJN8ge1Whu_fjg8BTbU4bDwGaNYGNSbMjpqDRrnkk8s5XjOX6ZLOnHG/pub';
    const DESCRIPTION = 'Events posted to the UK/EU Robot Combat Events Calendar as published by Bristol Bot Builders';
    const MAINTAINER = 'simon816';
    const PARAMETERS = [
        '' => [
            'country' => [
                'name' => 'Country Name',
                'type' => 'text',
                'exampleValue' => 'UK',
            ],
        ],
    ];

    public function collectData()
    {
        $this->events = [];
        $csv = getContents(self::URI . "?output=csv");
        $lines = explode("\n", $csv);
        $header = str_getcsv(array_shift($lines));
        foreach ($lines as $line) {
            $row = str_getcsv($line);
            $event = array_combine($header, $row);

            $tbc = preg_match('/^TB[AC]/', $event['title']);
            if ($tbc || $event['date'] == '-') {
                continue;
            }

            $country = $this->getInput('country');
            if ($country && $event['country'] != $country) {
                continue;
            }

            $start = $event['date'];
            $end = null;
            // e.g. 1-2 August 2026
            if (preg_match('/^(\d+)-(\d+)(.*)/', $event['date'], $matches)) {
                $start = $matches[1] . $matches[3];
                $end = $matches[2] . $matches[3];
            }

            $desc = $event['date'] . "\n" . "weight:" . $event['weight'] . ", " . $event['link'];

            $this->events[] = [
                'summary' => $event['title'],
                'description' => $desc,
                'location' => $event['address'],
                'startDate' => strtotime($start),
                'endDate' => ($end ? strtotime($end) : null),
            ];
        }
    }
}
