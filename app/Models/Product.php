<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'category_id',
        'name',
        'slug',
        'sku',
        'price',
        'compare_price',
        'stock',
        'short_description',
        'description',
        'featured_image',
        'gallery_images',
        'is_featured',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'stock' => 'integer',
            'is_featured' => 'boolean',
            'gallery_images' => 'array',
        ];
    }

    /**
     * The "booted" method of the model.
     * Clean up any associated storage files and references on deletion.
     */
    protected static function booted(): void
    {
        static::deleting(function (Product $product) {
            // Clean up locally stored featured image
            $rawFeatured = $product->getRawOriginal('featured_image');
            if ($rawFeatured && !str_starts_with($rawFeatured, 'http')) {
                $cleanPath = str_replace('/storage/', '', $rawFeatured);
                \Illuminate\Support\Facades\Storage::disk('public')->delete($cleanPath);
            }

            // Clean up locally stored gallery images
            $rawGallery = $product->getRawOriginal('gallery_images');
            if (is_string($rawGallery)) {
                $rawGallery = json_decode($rawGallery, true);
            }
            if (is_array($rawGallery)) {
                foreach ($rawGallery as $img) {
                    if ($img && !str_starts_with($img, 'http')) {
                        $cleanPath = str_replace('/storage/', '', $img);
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($cleanPath);
                    }
                }
            }
        });
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProfile::class, 'vendor_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return (int) round((($this->compare_price - $this->price) / $this->compare_price) * 100);
        }
        return null;
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Check if the authenticated user is an administrator or the specific vendor who owns this product.
     * Only Admin and the particular Vendor can view raw stock quantities and 'ready to ship' counts.
     */
    public function canViewStockDetails(?User $user = null): bool
    {
        $user = func_num_args() === 0 ? auth()->user() : $user;
        if (!$user) {
            return false;
        }

        // 1. Super Admin can see stock units
        if ($user->isAdmin()) {
            return true;
        }

        // 2. The particular vendor who owns this specific product can see stock units
        if ($user->isVendor() && $user->vendorProfile && $user->vendorProfile->id === $this->vendor_id) {
            return true;
        }

        return false;
    }

    /**
     * Get stock display text based on user authorization.
     */
    public function getStockStatusText(?User $user = null): string
    {
        if ($this->stock <= 0) {
            return 'Currently Out of Stock';
        }

        if ($this->canViewStockDetails($user)) {
            return "In Stock ({$this->stock} units ready to ship)";
        }

        return 'In Stock';
    }

    public function averageRating(): float
    {
        return (float) ($this->reviews()->avg('rating') ?: 5.0);
    }

    public function getReturnPolicyAttribute(): string
    {
        return '7-Day Free Replacement Guarantee: Eligible for free replacement within 7 days of delivery if defective, damaged, or not as described.';
    }

    /**
     * Resolve any product image (uploaded storage path, external link, or fallback)
     * into a fully qualified, browser-renderable URL.
     */
    public function getFeaturedImageAttribute($value): string
    {
        return self::resolveImageUrl($value);
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return self::resolveImageUrl($this->getRawOriginal('featured_image'));
    }

    public static function resolveImageUrl(?string $value): string
    {
        if (empty($value)) {
            return 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';
        }

        // Direct HTTP/HTTPS link (e.g. pasted image address or CDN)
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        // Clean up storage prefix if present
        $clean = ltrim($value, '/');
        if (str_starts_with($clean, 'storage/')) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }
}
