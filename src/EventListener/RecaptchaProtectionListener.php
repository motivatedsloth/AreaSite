<?php

/*
 * This file is part of the Area75 website.
 *
 * (c) Alan Buss <al@constellationwebservices.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Http\Event\CheckPassportEvent;
use ReCaptcha\ReCaptcha;
use Symfony\Component\HttpFoundation\RequestStack;
use App\Exception\InvalidRecaptchaException;

/**
 * @author Alan Buss <al@constellationwebservices.com>
 *
 * @final
 */
class RecaptchaProtectionListener implements EventSubscriberInterface
{
    private Recaptcha $recaptcha;
    private RequestStack $stack;

    public function __construct(ReCaptcha $recaptcha, RequestStack $stack)
    {
        $this->recaptcha = $recaptcha;
        $this->stack = $stack;
    }

    public function checkPassport(CheckPassportEvent $event): void
    {
        $request = $this->stack->getCurrentRequest();
        $token = $request->request->get('g-recaptcha-response');
        $resp = $this->recaptcha->verify($token, $request->getClientIp());

        if (!$resp->isSuccess()) {
            throw new InvalidRecaptchaException("Invalid Recaptcha Token");
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [CheckPassportEvent::class => ['checkPassport', 512]];
    }
}
