<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Code4Recovery\Spec;
use Twig\TwigFilter;
use App\Entity\Meeting;
use App\Entity\DaysTimes;

class AppExtension extends AbstractExtension
{

    public function getFilters(): array{
        return [
            new TwigFilter('meeting_type', [$this, 'meetingType']),
            new TwigFilter('meeting_days', [$this, 'getDays']),
            new TwigFilter('meeting_type_classes', [$this, 'meetingClasses']),
        ];
    }

    public function meetingType(string $type){
        $spec = new Spec();
        $types = $spec->getTypesByLanguage('en');
        $txt = $types[$type];
        $mtgs = ['Open', 'Closed'];
        if(array_search($txt, $mtgs) !== false){
            $txt .= " Meeting";
        }
        return $txt;
    }

    public function meetingClasses(array $types){
        $txt = "";
        foreach($types as $type){
            $txt .= " meeting-type-" . strtolower($type);
        }
        return $txt;
    }

    public function getDays(Meeting $meeting): string
    {
        $dayTime = new DaysTimes($meeting);

        $ret = "";
        $divider = "";
        foreach($dayTime->getDay() as $day){
            $ret .= $divider . DaysTimes::DAYS[$day];
            $divider = ", ";
        }
        return $ret;
    }

}
