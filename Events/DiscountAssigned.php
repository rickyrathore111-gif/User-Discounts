namespace YourVendor\UserDiscounts\Events;

class DiscountAssigned
{
    public $userId;
    public $discount;

    public function __construct($userId, $discount)
    {
        $this->userId = $userId;
        $this->discount = $discount;
    }
}
