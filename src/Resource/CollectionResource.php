<?php


namespace App\Resource;

class CollectionResource{

    public ?string $_self;
    public int $count;
    public array $data;

    public function __construct(?string $_self, array $data)
    {
        $this->_self = $_self;
        $this->count = count($data);
        $this->data = $data;
    }

}