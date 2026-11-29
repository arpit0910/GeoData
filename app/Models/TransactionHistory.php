<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class TransactionHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subscription_id',
        'plan_id',
        'coupon_id',
        'razorpay_payment_id',
        'razorpay_order_id',
        'amount',
        'discount_amount',
        'coupon_code',
        'plan_name',
        'billing_cycle',
        'status',
        'type',
        'credits',
    ];

    /**
     * Create a history row using only the columns present in the table, so an
     * environment with a lagging schema never blocks the surrounding action.
     */
    public static function record(array $attributes): self
    {
        $columns = array_flip(Schema::getColumnListing((new static)->getTable()));

        return static::create(array_intersect_key($attributes, $columns));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
}
