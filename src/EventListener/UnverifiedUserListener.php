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
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

/**
 * @author Alan Buss <al@constellationwebservices.com>
 *
 * @final
 */
class UnverifiedUserListener implements EventSubscriberInterface
{

    public function __construct(
        private RequestStack $request,
        private UrlGeneratorInterface $router
    ){
    }

    public function checkUser(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();
        if(!$user->isVerified()){
            $session = $this->request->getSession();
            $verifyPath = $this->router->generate('app_profile_resend_email');
            $message = "The email address for this account has not been verified. Only verified accounts can submit events and meeting updates. <a href='$verifyPath'>Click Here to resend confirmation email</a>";
            $session->getFlashBag()->add('success', $message);
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [LoginSuccessEvent::class => ['checkUser', 512]];
    }
}
