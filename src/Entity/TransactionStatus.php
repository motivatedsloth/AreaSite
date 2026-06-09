<?php

namespace App\Entity;

class TransactionStatus
{
       const PENDING = 0;
       const COMMITTED = 1;
       const DENIED = 2;
       const ERROR = 3;

}
