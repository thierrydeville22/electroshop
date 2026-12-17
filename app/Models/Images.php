<?php

namespace App\Models;

use Database\Factories\ImagesFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Images extends Model
{
    /** @use HasFactory<ImagesFactory> */
    use HasFactory;
    protected $primaryKey = 'images_id';
    protected $table = 'images';
    protected $fillable = [
        'images_id',
        'product_id',
        'image_path',
        'is_default',
        'sort_order',
    ];
 protected $casts = [
     'is_default' => 'boolean',
     'sort_order' => 'integer',
 ];
    public function product():belongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}
