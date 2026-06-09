<?php
/*
 * This file is part of the constellation/area package.
 *
 * (c) Constellation Web Services, LLC <http://www.constellationwebservices.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace App\GeoCoding;

/**
 * class Interface for Normalizing Service
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
interface LocationServiceInterface 
{

    public function textSearch(string $address) :string;

    public function placeDetail(string $placeId) :\StdClass;
}

