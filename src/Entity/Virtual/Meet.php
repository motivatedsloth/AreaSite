<?php
/*
 * This file is part of the Area 75 package.
 *
 * (c) Constellation Web Services, LLC <http://www.constellationwebservices.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace App\Entity\Virtual;

/**
 * Google Meet Interface
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class Meet implements VirtualMeetingInterface {
    private $url = "https://meet.google.com/";
    private $code;
    private $phone;
    private $pin;
    /**
     * To join the video meeting, click this link: https://meet.google.com/bnk-zajw-yhj
     Otherwise, to join by phone, dial +1 786-540-3524 and enter this PIN: 489 499 091#
     */
    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setPhone(string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPin(string $pin): static
    {
        $this->pin = $pin;

        return $this;
    }

    public function getPin(): ?string
    {
        return $this->pin;
    }

}

