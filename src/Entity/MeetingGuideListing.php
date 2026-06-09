<?php
/*
 * This file is part of the area 75 package.
 *
 * (c) Constellation Web Services, LLC <http://www.constellationwebservices.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace App\Entity;

use App\Entity\Meeting;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * Wrapper for meeting to meeting guide
 * @see https://github.com/code4recovery/spec
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class MeetingGuideListing {
    public string $name;
    public string $slug;
    public array $day;
    public string $time;
    public string $timezone =  "America/Chicago";
    public string $location = "";
    public string $formatted_address;
    public array $types;
    public string $notes;
    public string $updated;
    public string $url;
    public array $feedback_emails = ["webmaster@area75.org"];
    public string $entity = "Area 75 Southern Wisconsin";
    public string $conference_url;
    public string $conference_url_notes;
    public string $conference_phone;
    public string $conference_phone_notes;

    public function __construct(Meeting $meeting, UrlGeneratorInterface $url){
        $this->name = $meeting->getName();
        $this->slug = $meeting->getSlug();
        $this->day = $meeting->getDay();
        $this->time = $meeting->getStart()->format("H:i");
        $this->location_notes = $meeting->getLocation()->getNotes();
        $this->formatted_address = $meeting->getLocation()->getAddress();
        $this->types = $meeting->getTypes();
        if($meeting->getDescription()){
            $this->notes = $meeting->getDescription();
        }
        $this->updated = $meeting->getUpdated()
                                 ->setTimezone(new \DateTimeZone("UTC"))
                                 ->format("Y-m-d H:i:s");
        $this->url = $url->generate('constellation_meeting_view', ['id'=>$meeting->getId()], UrlGeneratorInterface::NETWORK_PATH);

        if($meeting->getLocation()->getName()){
            $this->location = $meeting->getLocation()->getName();
        }

        if($meeting->getConferenceUrl()){
            $this->conference_url = $meeting->getConferenceUrl();
            $this->conference_url_notes = $meeting->getConferenceUrlNotes() ?? "";
        }
        if($meeting->getConferencePhone()){
            $this->conference_phone = $meeting->getConferencePhone();
            $this->conference_phone_notes = $meeting->getConferencePhoneNotes() ?? "";
        }

    }
}

