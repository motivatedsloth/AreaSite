<?php

/*
 * This file is part of the Area 75 website.
 *
 * (c) Alan Buss <al@constellationwebservices.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Exception;

/**
 * This exception is thrown when the oauth token is invalid.
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class InvalidOauthException extends \RuntimeException
{
    public function getMessageKey(): string
    {
        return 'Invalid Oauth Code or Token';
    }
}
