namespace YourVendor\UserDiscounts\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use YourVendor\UserDiscounts\DiscountService;
use Tests\TestCase;

class DiscountServiceTest extends TestCase
{
    use RefreshDatabase;

    public function testDiscountApplication()
    {
        $discountService = new DiscountService();

        // Prepare mock user and discounts
        $user = factory(User::class)->create();
        $discount = factory(Discount::class)->create(['percentage' => 10]);

        $discountService->assignDiscount($user->id, $discount->id);
        
        $this->assertTrue($discountService->applyDiscount($user->id, 100) === 90);
    }
}
