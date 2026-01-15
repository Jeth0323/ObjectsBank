<?php
// customer class
class Customer
{
    public string $firstName;
    public string $lastName;
    public array $accounts;

    public function __construct($firstName, $lastName, $accounts)
    {
        $this->firstName = $firstName;
        $this->lastName  = $lastName;
        $this->accounts  = $accounts;
    }

// function that gets full name
    public function getFullName()
    {
        return $this->firstName . " " . $this->lastName;
    }
}
