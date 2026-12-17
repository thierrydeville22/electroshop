<?php
declare(strict_types=1);
namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;
    protected $primaryKey = 'category_id';
    protected $guarded = [];
    protected $table = 'categories';
    protected $casts = [

    ];

    public function product():HasMany
    {
       return $this->hasMany(Product::class, 'category_id', 'category_id');
    }
}
