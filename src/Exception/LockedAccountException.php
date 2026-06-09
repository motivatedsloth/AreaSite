<?php

/*
 * This file is part of the Area 75 website
 *
 * (c) Alan Buss <al@constellationwebservices.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Exception;

use Symfony\Component\Security\Core\Exception\AuthenticationException;

/**
 * This exception is thrown when the user account is locked.
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class LockedAccountException extends AuthenticationException
{
    public function getMessageKey(): string
    {
        return 'This account is locked, please contact the Area 75 Technology Committee';
    }
}
