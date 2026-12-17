<?php
declare(strict_types=1);
namespace App\Models;

use App\Enums\ProductCondition;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $table = 'products';

    protected $primaryKey = 'product_id';

    protected $fillable = [
        'product_id','category_id','product_code','product_name',
        'product_brand','product_condition','product_price','product_image',
        'product_description','product_status',
        'product_uuid', 'product_discount', 'product_slug', 'product_quantity', 'product_short_description', 'product_long_description', 'product_tags',
    ];

    protected $casts = [
        'product_condition' => ProductCondition::class,
    ];

    public function category(): belongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(Images::class, 'product_id', 'product_id');
    }

    public function poster()
    {
        return $this->hasOne(Images::class, 'product_id', 'product_id')
            ->where('is_default', true);
    }

}
