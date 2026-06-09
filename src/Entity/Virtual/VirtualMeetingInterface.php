<?php
/*
 * This file is part of the Area 75 Website package.
 *
 * (c) Constellation Web Services, LLC <http://www.constellationwebservices.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace App\Entity\Virtual;

use Symfony\Component\Serializer\Annotation\DiscriminatorMap;

/**
 * interface for virtual meeting information
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
#[DiscriminatorMap(
    typeProperty: 'type',
        mapping: [
            'zoom'=>Zoom::class,
            'meet'=>Meet::class,
        ]
)]
interface VirtualMeetingInterface {

}

