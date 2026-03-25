<?php

namespace Tests\Feature\API;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected function makeJsonBanner(?Banner $banner): ?array
    {
        return $banner ? [
            'id'          => $banner->id,
            'title'       => $banner->title,
            'image_url'   => $banner->imageUrl,
            'content'     => $banner->content,
            'button_text' => $banner->button_text,
            'button_url'  => $banner->button_url,
            'product'     => $this->makeJsonShowProduct($banner->getProduct()),
            'category'    => $this->makeJsonCategory($banner->getCategory()),
            'type'        => $banner->type,
            'active'      => $banner->active,
        ] : null;
    }

    protected function makeJsonBanners(Collection $banners): array
    {
        return $banners->map(fn (Banner $banner) => $this->makeJsonBanner($banner))->toArray();
    }

    protected function makeJsonCatalog(?Category $category): ?array
    {
        return $category ? [
            'id'     => $category->id,
            'title'  => $category->title,
            'url'    => $category->url,
            'code'   => $category->code,
            'type'   => Menu::TYPE_CATALOG,
            'active' => $category->active,
            'entity' => 'category',
        ] : null;
    }

    protected function makeJsonCatalogs(Collection $categories): array
    {
        return $categories->map(fn (Category $category) => $this->makeJsonCatalog($category))->toArray();
    }

    protected function makeJsonTreeCatalog(?Category $category): ?array
    {
        return $category ? array_merge(
            $this->makeJsonCatalog($category),
            [
                'parent'   => $this->makeJsonCatalog($category->getParent()),
                'children' => $this->makeJsonChildrenCatalogs($category->getActiveChildren()),
            ]
        ) : null;
    }

    protected function makeJsonTreeCatalogs(Collection $categories): array
    {
        return $categories->map(fn (Category $category) => $this->makeJsonTreeCatalog($category))->toArray();
    }

    protected function makeJsonChildrenCatalogs(Collection $menus): array
    {
        return $menus->map(fn (Category $category) => array_merge(
            $this->makeJsonCatalog($category),
            [
                'children' => $this->makeJsonChildrenCatalogs($category->getActiveChildren()),
            ]
        ))->toArray();
    }

    protected function makeJsonCategory(?Category $category): ?array
    {
        return $category ? [
            'id'                   => $category->id,
            'title'                => $category->title,
            'code'                 => $category->code,
            'image_url'            => $category->imageUrl,
            'background_image_url' => $category->backgroundImageUrl,
            'active'               => $category->active,
        ] : null;
    }

    protected function makeJsonCategories(Collection $categories): array
    {
        return $categories->map(fn (Category $category) => $this->makeJsonCategory($category))->toArray();
    }

    protected function makeJsonTreeCategory(?Category $category): ?array
    {
        return $category ? array_merge(
            $this->makeJsonCategory($category),
            [
                'parent'   => $this->makeJsonCategory($category->getParent()),
                'children' => $this->makeJsonChildrenCategories($category->getActiveChildren()),
            ]
        ) : null;
    }

    protected function makeJsonTreeCategories(Collection $categories): array
    {
        return $categories->map(fn (Category $category) => $this->makeJsonTreeCategory($category))->toArray();
    }

    protected function makeJsonChildrenCategories(Collection $categories): array
    {
        return $categories->map(fn (Category $category) => array_merge(
            $this->makeJsonCategory($category),
            [
                'children' => $this->makeJsonChildrenCategories($category->getActiveChildren()),
            ]
        ))->toArray();
    }

    protected function makeJsonMenu(?Menu $menu): ?array
    {
        return $menu ? [
            'id'     => $menu->id,
            'title'  => $menu->title,
            'url'    => $menu->url,
            'code'   => $menu->code,
            'type'   => $menu->type,
            'active' => $menu->active,
            'entity' => 'menu',
        ] : null;
    }

    protected function makeJsonMenus(Collection $menus): array
    {
        return $menus->map(fn (Menu $menu) => $this->makeJsonMenu($menu))->toArray();
    }

    protected function makeJsonTreeMenu(?Menu $menu): ?array
    {
        return $menu ? array_merge(
            $this->makeJsonMenu($menu),
            [
                'parent'   => $this->makeJsonMenu($menu->getParent()),
                'children' => $this->makeJsonChildrenMenus($menu->getActiveChildren()),
            ]
        ) : null;
    }

    protected function makeJsonTreeMenus(Collection $menus): array
    {
        return $menus->map(fn (Menu $menu) => $this->makeJsonTreeMenu($menu))->toArray();
    }

    protected function makeJsonChildrenMenus(Collection $menus): array
    {
        return $menus->map(fn (Menu $menu) => array_merge(
            $this->makeJsonMenu($menu),
            [
                'children' => $this->makeJsonChildrenMenus($menu->getActiveChildren()),
            ]
        ))->toArray();
    }

    protected function makeJsonProduct(?Product $product): ?array
    {
        return $product ? [
            'id'              => $product->id,
            'title'           => $product->title,
            'description'     => $product->description,
            'content'         => $product->content,
            'sku'             => $product->sku,
            'image_url'       => $product->imageUrl,
            'price'           => $product->price,
            'print_price'     => $product->printPrice,
            'old_price'       => $product->old_price,
            'print_old_price' => $product->printOldPrice,
            'count'           => $product->count,
            'new'             => $product->new,
            'hit'             => $product->hit,
            'sale'            => $product->sale,
            'print_sale'      => $product->printSale,
            'active'          => $product->active,
        ] : null;
    }

    protected function makeJsonShowProduct(?Product $product): ?array
    {
        return $product ? array_merge($this->makeJsonProduct($product), [
            'category'        => $this->makeJsonCategory($product->getCategory()),
            'product_images'  => [],
            'group_products'  => [],
            'tags'            => [],
            'reviews'         => [],
            'count_reviews'   => 0,
            'average_rating'  => $product->getAverageRating(),
        ]) : null;
    }
}
