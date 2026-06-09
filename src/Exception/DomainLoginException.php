<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Exception;

use Symfony\Component\Security\Core\Exception\AuthenticationException;

/**
 * This exception is thrown when an area user attempts password login.
 */
class DomainLoginException extends AuthenticationException
{
    public function getMessageKey(): string
    {
        return 'All area75.org accounts must use Google login';
    }
}
