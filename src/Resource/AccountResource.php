<?php


namespace App\Resource;

class AccountResource{

    public ?string $_self;
    public string $name;
    public string $type;
    public ?\DateTimeImmutable $expiryDate;

    public function __construct(?string $_self, string $name, string $type, ?\DateTimeImmutable $expiryDate )
    {
        $this->name = $name;
        $this->type = $type;
        $this->expiryDate = $expiryDate;
    }

}