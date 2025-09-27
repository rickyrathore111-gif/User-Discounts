namespace YourVendor\UserDiscounts;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use YourVendor\UserDiscounts\Events\DiscountAssigned;
use YourVendor\UserDiscounts\Events\DiscountRevoked;
use YourVendor\UserDiscounts\Events\DiscountApplied;

class DiscountService
{
    protected $discountRepository;

    public function __construct(DiscountRepository $discountRepository)
    {
        $this->discountRepository = $discountRepository;
    }

    public function assignDiscount($userId, $discountId)
    {
        $discount = $this->discountRepository->findActiveDiscount($discountId);

        if (!$discount || $this->discountRepository->hasReachedUsageCap($userId, $discountId)) {
            return false;
        }

        DB::transaction(function () use ($userId, $discount) {
            $this->discountRepository->assignDiscountToUser($userId, $discount);
            event(new DiscountAssigned($userId, $discount));
        });

        return true;
    }

    public function revokeDiscount($userId, $discountId)
    {
        $this->discountRepository->revokeDiscount($userId, $discountId);
        event(new DiscountRevoked($userId, $discountId));
    }

    public function applyDiscount($userId, $originalPrice)
    {
        $discounts = $this->discountRepository->getEligibleDiscountsForUser($userId);
        $totalDiscount = 0;

        foreach ($discounts as $discount) {
            if (Carbon::now()->greaterThanOrEqualTo($discount->start_date) &&
                Carbon::now()->lessThanOrEqualTo($discount->end_date)) {
                $totalDiscount += $discount->percentage;
            }
        }

        $finalPrice = $originalPrice * (1 - $totalDiscount / 100);

        event(new DiscountApplied($userId, $totalDiscount, $finalPrice));
        
        return round($finalPrice, 2);
    }
}
