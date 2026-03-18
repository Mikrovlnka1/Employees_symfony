<?php


namespace App\Resource;

class EmployeeResource{

    public ?string $_self;
    public string $firstName;
    public string $lastName;
    public string $email;
    public ?string $phone;
    public \DateTimeImmutable $birthDate;
    public ?string $website;
    public ?string $image;
    public string $bio;
    public array $positions;

    public function __construct(?string $_self, string $firstName, string $lastName, string $email, ?string $phone, \DateTimeImmutable $birthDate, ?string $website, ?string $image, array $positions, string $bio)
    {
        $this->_self = $_self;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->phone = $phone;
        $this->birthDate = $birthDate;
        $this->website = $website;
        $this->image = $image;
        $this->positions = $positions;
        $this->bio = $bio;
    }

}