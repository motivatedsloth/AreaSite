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

use Symfony\Contracts\HttpClient\HttpClientInterface;
use App\Exception\PlacesSearchException;

/**
 * Google Places Api TextSearch
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class Google implements LocationServiceInterface 
{
    private $base_uri = "https://places.googleapis.com/v1/";
    /** @var detail fields to get from google **/
    private $fieldMask = "id,name,formattedAddress,location,googleMapsUri,types,displayName";


    public function __construct(
        private HttpClientInterface $client,
        private string $api_key,
    ){
    }

    /** performa a google textSearch(new) for this address
     *  returns a placeId for a location
     *  throws error on 0 or more than 1 result
     *
     * @param string $address
     * @return string placeId
     *
     * @throws PlacesSearchException 
     */
    public function textSearch(string $address) :string
    {
        $query = ['textQuery'=>$address];
        $ret =  $this->client->request(
            'POST',
            $this->base_uri . 'places:searchText',
            [
                'body'=>$query,
                'headers'=>[
                    "X-Goog-Api-Key"=>$this->api_key,
                    'X-Goog-FieldMask'=>'places.id'
                ]
            ]
        );
        $places = json_decode($ret->getContent());
        $count = count($places->places);
        if(1 != $count){

            $exc = new PlacesSearchException("Search for {$address}) returned {$count} results: " . json_encode($places));
            //$exc->setResults($places);
            throw $exc;
        }
        return $places->places[0]->id;
    }

    /** 
     * performa a google placeDetail(new) for this placeId
     *
     * @param string $placeId
     * @return StdClass 
     */
    public function placeDetail(string $placeId) :\StdClass
    {
        $ret =  $this->client->request(
            'GET',
            $this->base_uri . "places/{$placeId}",
            [
                'headers'=>[
                    'X-Goog-Api-Key'=>$this->api_key,
                    'X-Goog-FieldMask'=>$this->fieldMask
                ]
            ]
        );
        $places = json_decode($ret->getContent());
        return $places;
    }
}

