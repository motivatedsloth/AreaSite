<?php
/*
 * This file is part of the constellation/area package.
 *
 * (c) Constellation Web Services, LLC <http://www.constellationwebservices.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace App\Importer;

use App\Importer\MappingInterface;
use App\Importer\MeetingLocationImporter;

/**
 * Factory to create mapping instances
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class MappingFactory {

    public function __construct(
        private MeetingLocationImporter $location_import,
    ){
    }

    public function create(string $mapping): MappingInterface
    {
        return new $mapping($this->location_import);
    }
}

