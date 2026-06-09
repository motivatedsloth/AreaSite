<?php

/*
 * This file is part of the Area 75 website.
 *
 * (c) Alan Buss <al@constellationwebservices.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Http\Event\CheckPassportEvent;
use App\Exception\LockedAccountException;

/**
 * @author Alan Buss <al@constellationwebservices.com>
 *
 * @final
 */
class LockedUserListener implements EventSubscriberInterface
{

    public function isLocked(CheckPassportEvent $event): void
    {
        $passport = $event->getPassport();
        if($passport->getUser()->isLocked()){
            throw new LockedAccountException("This account is locked, please contact the Area 75 Technology Committee.");
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CheckPassportEvent::class => ['isLocked']
        ];
    }
}
