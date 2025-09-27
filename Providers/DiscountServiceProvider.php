namespace YourVendor\UserDiscounts\Providers;

use Illuminate\Support\ServiceProvider;
use YourVendor\UserDiscounts\DiscountService;

class DiscountServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(DiscountService::class, function ($app) {
            return new DiscountService($app['YourVendor\UserDiscounts\DiscountRepository']);
        });
    }
}
