<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Auction extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'product_description',
        'product_price',
        'product_image',
        'product_sku',
        'product_category_id',
        'product_brand',
        'start_price',
        'subscription_fee',
        'min_bid_value',
        'max_bid_value',
        'start_time',
        'end_time',
        'is_active',
        'admin_id',
        'winner_user_id'
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function bids()
    {
        return $this->hasMany(AuctionBid::class);
    }

    public function isRunning()
    {
        return $this->is_active && now()->between($this->start_time, $this->end_time);
    }

    public function isValidBid($value)
    {
        return in_array(floatval($value), [
            floatval($this->min_bid_value),
            floatval($this->max_bid_value)
        ]);
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_user_id');
    }
    public function subscriptions()
{
    return $this->belongsToMany(User::class, 'auction_subscriptions')
                ->withPivot('subscribed_at');
}

}
