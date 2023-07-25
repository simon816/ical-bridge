<?php

class TicketlineBridge extends ICalBridge\BridgeAbstract
{

    const NAME = 'Ticketline';
    const URI = 'https://www.ticketline.co.uk/';
    const DESCRIPTION = 'Ticketline Venue Events';
    const MAINTAINER = 'simon816';
    const PARAMETERS = [
        '' => [
            'venue' => [
                'name' => 'Venue',
                'type' => 'text',
                'exampleValue' => 'bath-forum',
            ],
        ],
    ];

    public function collectData()
    {
        $this->events = [];

        $venue = $this->getInput('venue');
        $html = getSimpleHTMLDOM($this->getURI() . "venue/$venue", [], [
            // This madness is because openssl doesn't like the ciphers
            CURLOPT_SSL_CIPHER_LIST => 'DEFAULT@SECLEVEL=0',
        ]);
        $eventSubtypes = ['MusicEvent', 'ComedyEvent'];
        foreach ($html->find('script[type="application/ld+json"]') as $ld_json) {
            $doc = json_decode($ld_json->innertext, true);
            if ($doc['@context'] === 'http://schema.org') {
                if ($doc['@type'] === 'Event' || in_array($doc['@type'], $eventSubtypes)) {
                    $this->addJsonLDEvent($doc);
                } else {
                    Logger::warning('Found unknown type of event: ' . $doc['@type']);
                }
            } else {
                Logger::warning('Found unexpected JsonLD context: ' . $doc['@context']);
            }
        }
    }

    private function addJsonLDEvent($event) {
        $this->events[] = [
            'summary' => $event['name'],
            'description' => $event['url'],
            'location' => $event['location']['name'],
            'startTime' => strtotime($event['startDate']),
        ];
    }
}
