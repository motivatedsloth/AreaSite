<?php
/*
 * This file is part of the constellation/area package.
 *
 * (c) Constellation Web Services, LLC <http://www.constellationwebservices.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace App\Exception;

/**
 * Exception thrown when TextSearch returns incorrect results
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class PlacesSearchException extends \RuntimeException {
    protected $results;

    public function setResults(array $results) :void 
    {
        $this->results = $results;
    }

    public function getResults() :array
    {
        return $this->results;
    }
}

