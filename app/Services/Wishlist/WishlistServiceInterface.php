<?php

namespace App\Services\Wishlist;

interface WishlistServiceInterface
{
    public function getWishlist(): array;

    public function isValid(): bool;
}
