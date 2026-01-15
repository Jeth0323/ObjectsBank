<?php
// Account class
class Account
{
    public int $number;
    public string $type;
    public float $balance;

    public function __construct($number, $type, $balance)
    {
        $this->number  = $number;
        $this->type    = $type;
        $this->balance = $balance;
    }
}
