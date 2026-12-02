<?php
declare(strict_types=1);

class event
{
    public static int $nextId = 1;

    public ?int $id;
    public string $title;
    public DateTime $event_date;
    public string $location;
    public string $description;

    public function __construct(string $fname, DateTime $event_date, string $location, string $description)
    {
        $this->id = self::$nextId;
        $this->title = $fname;
        $this->event_date = $event_date;
        $this->location = $location;
        $this->description = $description;
    }

    // public function formattedPrice(): string 
    // {
    //     return '$' . number_format($this->food_item_price, 2);
    // }

    // public static function fromRow(array $row): event
    // {
    //     return new event (
    //         $row['customer_first_name'],
    //         $row['customer_last_name'],
    //         $row['food_item_name'],
    //         (float) $row['food_item_price']
    //     );
    // }
}