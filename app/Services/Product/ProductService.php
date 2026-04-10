<?php

namespace App\Services\Product;

use App\Http\Filters\API\ProductFilter;
use App\Models\Category;
use App\Models\Color;
use App\Models\ColorProduct;
use App\Models\Group;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductTag;
use App\Models\Tag;
use App\Services\Banner\BannerService;
use App\Services\BaseService;
use App\Services\Category\CategoryService;
use App\Services\Color\ColorService;
use App\Services\Group\GroupService;
use App\Services\Tag\TagService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class ProductService extends BaseService implements ProductServiceInterface
{
    private const REDIS_KEY = 'product';
    private const CONFIG_NAME = 'product';
    private const TABS_LIMIT = 10;

    private array $config = [];
    private ?Product $product = null;
    private ProductDataService $productDataService;

    public function __construct(?Product $product = null, ?ProductDataService $productDataService = null)
    {
        $this->initConfig();
        if ($product) {
            $this->initFromProduct($product, $productDataService);
            return;
        }
        if ($productDataService === null) {
            $productDataService = new ProductDataService();
        }
        $this->initFromProductDataService($productDataService);
    }

    private function initConfig(): void
    {
        $this->config = Config::get(self::CONFIG_NAME) ?? [];
    }

    private function getConfig(): array
    {
        if (empty($this->config)) {
            $this->initConfig();
        }
        return $this->config;
    }

    private function initFromProduct(Product $product, ?ProductDataService $productDataService = null): void
    {
        if ($productDataService) {
            $this->setDefaultData($product, $productDataService);
        } else {
            $productDataService = new ProductDataService($this->getDataFromProduct($product));
        }
        $this->initFromProductDataService($productDataService);
        $this->setProduct($product);
    }

    private function setDefaultData(Product $product, ProductDataService $productDataService): void
    {
        if ($productDataService->getPreviewImageUrl() === null && $product->preview_image !== null) {
            $productDataService->setPreviewImageUrl($product->preview_image);
        }
    }

    private function getDataFromProduct(Product $product): array
    {
        return [
            'title'                => $product->title,
            'description'          => $product->description,
            'content'              => $product->content,
            'sku'                  => $product->sku,
            'preview_image_url'    => $product->preview_image,
            'price'                => $product->price,
            'old_price'            => $product->old_price,
            'count'                => $product->count,
            'new'                  => $product->new,
            'hit'                  => $product->hit,
            'active'               => $product->active,
            'sort'                 => $product->sort,
            'category_id'          => $product->category_id,
            'tag_ids'              => $product->getTagIds(),
            'color_ids'            => $product->getColorIds(),
            'group_id'             => $product->group_id,
            'product_images'       => (array)$product->getProductImages(),
        ];
    }

    private function initFromProductDataService(ProductDataService $productDataService): void
    {
        $this->setProductDataService($productDataService);
    }

    private function setProductDataService(ProductDataService $productDataService): void
    {
        $this->productDataService = $productDataService;
    }

    private function getProduct(): ?Product
    {
        return $this->product;
    }

    private function setProduct(Product $product): void
    {
        $this->product = $product;
    }

    private function getProductDataService(): ProductDataService
    {
        return $this->productDataService;
    }

    private function getDataCacheKey(array $data, string $type): string
    {
        $strData = md5(json_encode($data));
        $key = self::REDIS_KEY . ":{$type}:{$strData}";
        $this->registerDataCacheKey($key);
        return $key;
    }

    protected function getKeysCacheKey(): string
    {
        return self::REDIS_KEY . ":keys";
    }

    private function getIndexCacheKey(array $data): string
    {
        return $this->getDataCacheKey($data, 'index');
    }

    private function getPricesCacheKey(): string
    {
        return self::REDIS_KEY . ":prices";
    }

    private function getTabCacheKey(array $data): string
    {
        return $this->getDataCacheKey($data, 'tab');
    }

    private function getShowByIdCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":show_by_id:{$id}";
    }

    private function getShowBySkuCacheKey(string $sku): string
    {
        return self::REDIS_KEY . ":show_by_sku:{$sku}";
    }

    private function getCategoryCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":category:{$id}";
    }

    private function getTagsCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":tags:{$id}";
    }

    private function getColorsCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":colors:{$id}";
    }

    private function getGroupCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":group:{$id}";
    }

    private function getImagesCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":images:{$id}";
    }

    private function getReviewsCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":reviews:{$id}";
    }

    protected function refreshIndex(): void
    {
        $this->unregisterDataCacheKey();
        Cache::forget($this->getPricesCacheKey());
    }

    protected function refreshShow(Product $product): void
    {
        $this->refreshShowById($product->id);
        $this->refreshShowBySku($product->sku);
    }

    private function refreshShowById(int $id): void
    {
        Cache::forget($this->getShowByIdCacheKey($id));
        Cache::forget($this->getCategoryCacheKey($id));
        Cache::forget($this->getTagsCacheKey($id));
        Cache::forget($this->getColorsCacheKey($id));
        Cache::forget($this->getGroupCacheKey($id));
        Cache::forget($this->getImagesCacheKey($id));
        Cache::forget($this->getReviewsCacheKey($id));
    }

    private function refreshShowBySku(string $sku): void
    {
        Cache::forget($this->getShowBySkuCacheKey($sku));
    }

    private function getRelations(Product $product): array
    {
        return [
            ['service' => new BannerService(),        'models' => $product->banners],
            ['service' => new CategoryService(),      'model'  => $product->category],
            ['service' => new GroupService(),         'model'  => $product->group],
            ['service' => new ProductReviewService(), 'models' => $product->productReviews],
        ];
    }

    public function getPrintSaleTemplate(): string
    {
        return $this->getConfig()['print_sale_template'] ?? '';
    }

    private function getDefaultMinPrice(): int
    {
        return $this->getConfig()['default_min_price'] ?? 0;
    }

    private function getDefaultMaxPrice(): int
    {
        return $this->getConfig()['default_max_price'] ?? PHP_INT_MAX;
    }

    public function getSale(): int
    {
        $oldPrice = $this->getProduct()?->old_price;
        $price = $this->getProduct()?->price;
        if (empty($oldPrice) || $oldPrice <= $price) {
            return 0;
        }
        return ($oldPrice - $price) * 100 / $oldPrice;
    }

    public function getPrintSale(): ?string
    {
        $sale = $this->getSale();
        return $sale > 0 ? str_replace('{value}', $sale, $this->getPrintSaleTemplate()) : null;
    }

    private function getProductFormData(): array
    {
        $productDataService = $this->getProductDataService();
        return [
            'title'          => $productDataService->getTitle(),
            'description'    => $productDataService->getDescription(),
            'content'        => $productDataService->getContent(),
            'sku'            => $productDataService->getSku(),
            'preview_image'  => $productDataService->getPreviewImageUrl(),
            'price'          => $productDataService->getPrice(),
            'old_price'      => $productDataService->getOldPrice(),
            'count'          => $productDataService->getCount(),
            'new'            => $productDataService->getNew() ?? false,
            'hit'            => $productDataService->getHit() ?? false,
            'active'         => $productDataService->getActive() ?? false,
            'sort'           => $productDataService->getSort() ?? 0,
            'category_id'    => $productDataService->getCategoryId(),
            'group_id'       => $productDataService->getGroupId(),
        ];
    }

    public function storeProduct(): Product|false
    {
        try {
            DB::beginTransaction();
            $this->preparePreviewImage();
            $product = Product::query()->create($this->getProductFormData());
            if (empty($product)) {
                throw new Exception('Не удалось выполнить store');
            }
            $this->setProduct($product);
            $this->storeProductTags();
            $this->storeProductColors();
            $this->storeProductImages();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($product->id);
        $this->refreshShowBySku($product->sku);
        $relationsAfter = $this->getRelations($product);
        $this->refreshRelations($relationsAfter);
        return $product;
    }

    private function preparePreviewImage(): void
    {
        $productDataService = $this->getProductDataService();
        $previewImage = $productDataService->getPreviewImage();
        if (empty($previewImage)) {
            if ($productDataService->getPreviewImageClear()) {
                $productDataService->clearPreviewImageUrl();
            }
            return;
        }
        $previewImageUrl = $this->putImageToStorage($previewImage);
        $productDataService->setPreviewImageUrl($previewImageUrl);
    }

    private function storeProductTags(): void
    {
        $productDataService = $this->getProductDataService();
        foreach ($productDataService->getTagIds() as $tagId) {
            ProductTag::query()->firstOrCreate([
                'product_id' => $this->getProduct()->id,
                'tag_id'     => $tagId,
            ]);
        }
    }

    private function storeProductColors(): void
    {
        $productDataService = $this->getProductDataService();
        foreach ($productDataService->getColorIds() as $colorId) {
            ColorProduct::query()->firstOrCreate([
                'product_id' => $this->getProduct()->id,
                'color_id'   => $colorId,
            ]);
        }
    }

    private function storeProductImages(): void
    {
        $productDataService = $this->getProductDataService();
        foreach ($productDataService->getProductImages() as $productImage) {
            $filePath = $this->putImageToStorage($productImage);
            ProductImage::query()->firstOrCreate([
                'file_path'  => $filePath,
                'product_id' => $this->getProduct()->id,
            ]);
        }
    }

    public function updateProduct(): bool
    {
        $product = $this->getProduct();
        $relationsBefore = $this->getRelations($product);
        $skuBefore = $product->sku;
        try {
            DB::beginTransaction();
            $this->preparePreviewImage();
            $this->syncProduct();
            if ($product->update($this->getProductFormData()) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($product->id);
        $this->refreshShowBySku($skuBefore);
        $this->refreshRelations($relationsBefore);
        $product = $product->fresh();
        $this->refreshShowBySku($product->sku);
        $relationsAfter = $this->getRelations($product);
        $this->refreshRelations($relationsAfter);
        return true;
    }

    private function syncProduct(): void
    {
        $this->syncProductImage();
        $this->syncProductTags();
        $this->syncProductColors();
        $this->syncProductImages();
    }

    private function syncProductImage(): void
    {
        $product = $this->getProduct();
        $productDataService = $this->getProductDataService();
        if ($product->preview_image && $productDataService->getPreviewImageUrl() !== $product->preview_image) {
            $this->deleteImageFromStorage($product->preview_image);
        }
    }

    private function syncProductTags(): void
    {
        $product = $this->getProduct();
        $productDataService = $this->getProductDataService();
        $product->tags()->withTimeStamps()->sync($productDataService->getTagIds());
    }

    private function syncProductColors(): void
    {
        $product = $this->getProduct();
        $productDataService = $this->getProductDataService();
        $product->colors()->withTimeStamps()->sync($productDataService->getColorIds());
    }

    private function syncProductImages(): void
    {
        $product = $this->getProduct();
        $productDataService = $this->getProductDataService();
        foreach ($product->productImages as $productImage) {
            if (in_array($productImage->file_path, $productDataService->getProductImagesClear(), true)) {
                $this->deleteImageFromStorage($productImage->file_path);
                $productImage->delete();
            }
        }
        foreach ($productDataService->getProductImages() as $productImage) {
            $filePath = $this->putImageToStorage($productImage);
            ProductImage::query()->create([
                'file_path'  => $filePath,
                'product_id' => $product->id,
            ]);
        }
    }

    public function deleteProduct(): bool
    {
        $product = $this->getProduct();
        $relationsBefore = $this->getRelations($product);
        $idBefore = $product->id;
        $skuBefore = $product->sku;
        try {
            DB::beginTransaction();
            $product->delete();
            if ($product->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            $this->deleteProductImages();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($idBefore);
        $this->refreshShowBySku($skuBefore);
        $this->refreshRelations($relationsBefore);
        return true;
    }

    private function deleteProductImages(): void
    {
        $product = $this->getProduct();
        if ($product->preview_image) {
            $this->deleteImageFromStorage($product->preview_image);
        }
        foreach ($product->productImages as $productImage) {
            $this->deleteImageFromStorage($productImage->file_path);
            $productImage->delete();
        }
    }

    public function getProducts(array $data): LengthAwarePaginator
    {
        return Cache::remember($this->getIndexCacheKey($data), $this->getDefaultTtl(), function () use ($data) {
            return $this->loadProducts($data);
        });
    }

    protected function loadProducts(array $data): LengthAwarePaginator
    {
        $filter = app()->make(ProductFilter::class, ['queryParams' => array_filter($data)]);
        list($sort, $order) = $this->getSortFromData($data);
        $products = Product::query()->orderBy($sort, $order)->filter($filter);
        $page = (int)($data['page'] ?? $this->getDefaultPage());
        $pageSize = (int)($data['page_size'] ?? $this->getDefaultPageSize());
        return $products->paginate($pageSize, page: $page);
    }

    private function getSortFromData(array $data): array
    {
        $sort = $data['sort'] ?? '';
        $sortData = $this->getSortData();
        if (empty($sortData[$sort])) {
            return $this->getDefaultSort();
        }
        return explode('-', $sort);
    }

    public function getFilterData(array $data): array
    {
        $categoryId = (int)($data['category_id'] ?? 0);
        if ($categoryId > 0) {
            return $this->getFilterCategoryData($categoryId);
        }
        $categoryService = new CategoryService();
        $mainCategories = $categoryService->getMainCategories();
        $tagService = new TagService();
        $colorService = new ColorService();
        return [
            'categories' => $mainCategories,
            'colors'     => $colorService->getColors(),
            'tags'       => $tagService->getTags(),
            'price'      => $this->getPrices(),
        ];
    }

    protected function getFilterCategoryData(int $categoryId): array
    {
        $categoryService = new CategoryService();
        $category = $categoryService->getCategoryById($categoryId);
        if (empty($category)) {
            return [
                'categories' => [],
                'colors'     => [],
                'tags'       => [],
                'price'      => [
                    'max' => $this->getDefaultMaxPrice(),
                    'min' => $this->getDefaultMinPrice(),
                ],
            ];
        }
        $products = $category->getAllActiveProducts();
        $prices = $this->getProductAttributeValues($products, 'price');
        return [
            'categories' => $category->getActiveChildren(),
            'colors'     => $this->getProductEntityValues($products, 'getColors'),
            'tags'       => $this->getProductEntityValues($products, 'getTags'),
            'price'      => [
                'max' => $prices ? max($prices) : $this->getDefaultMaxPrice(),
                'min' => $prices ? min($prices) : $this->getDefaultMinPrice(),
            ],
        ];
    }

    private function getProductAttributeValues(Collection $products, string $attributeName): array
    {
        $values = [];
        foreach ($products as $product) {
            $values[$product->id] = $product->$attributeName;
        }
        return $values;
    }

    private function getProductEntityValues(Collection $products, string $functionName): Collection
    {
        $collection = Collection::empty();
        foreach ($products as $product) {
            $entities = call_user_func([$product, $functionName]);
            $collection = $collection->merge($entities);
        }
        return $collection;
    }

    protected function getPrices(): array
    {
        return Cache::remember($this->getPricesCacheKey(), $this->getDefaultTtl(), function () {
            return $this->loadPrices();
        });
    }

    protected function loadPrices(): array
    {
        $maxPrice = Product::query()
            ->where([['price', '>', 0], $this->getIsActiveCondition()])
            ->orderBy('price', 'DESC')
            ->first()
            ?->price;
        $minPrice = Product::query()
            ->where([['price', '>', 0], $this->getIsActiveCondition()])
            ->orderBy('price', 'ASC')
            ->first()
            ?->price;
        return [
            'max' => $maxPrice ?? $this->getDefaultMaxPrice(),
            'min' => $minPrice ?? $this->getDefaultMinPrice(),
        ];
    }

    public function getSortData(): array
    {
        return $this->getConfig()['sort_data'] ?? [];
    }

    public function getProductTabs(array $data): array
    {
        return Cache::remember($this->getTabCacheKey($data), $this->getDefaultTtl(), function () use ($data) {
            return $this->loadProductTabs($data);
        });
    }

    protected function loadProductTabs(array $data): array
    {
        $productTabs = [];
        $tabs = $data['tabs'] ?? [];
        $tabsLimit = $this->getTabsLimit();
        list($sort, $order) = $this->getDefaultSort();
        foreach ($tabs as $tabName) {
            if (empty(Product::ENABLED_TABS[$tabName])) {
                continue;
            }
            $filter = app()->make(ProductFilter::class, ['queryParams' => [
                $tabName => 1,
            ]]);
            $products = Product::query()->orderBy($sort, $order)->filter($filter)->limit($tabsLimit)->get();
            $productTabs[$tabName] = $products;
        }
        return $productTabs;
    }

    private function getTabsLimit(): string
    {
        return $this->getConfig()['tabs_limit'] ?? self::TABS_LIMIT;
    }

    public function getShowUrlTemplate(): string
    {
        return config('app.url') . $this->getConfig()['show_url_template'] ?? '';
    }

    public function getShowUrl(?string $sku = null): ?string
    {
        if ($sku === null) {
            $product = $this->getProduct();
            $sku = $product?->sku;
        }
        return $sku ? str_replace('{sku}', $sku, $this->getShowUrlTemplate()) : null;
    }

    public function getProductById(int $id): ?Product
    {
        return Cache::remember(
            $this->getShowByIdCacheKey($id),
            $this->getDefaultTtl(),
            function () use ($id) {
                return $this->loadProductById($id);
            }
        );
    }

    protected function loadProductById(int $id): ?Product
    {
        return Product::query()->where([
            $this->getIsActiveCondition(),
        ])->find($id);
    }

    public function getProductBySku(string $sku): Product
    {
        return Cache::remember(
            $this->getShowBySkuCacheKey($sku),
            $this->getDefaultTtl(),
            function () use ($sku) {
                return $this->loadProductBySku($sku);
            }
        );
    }

    protected function loadProductBySku(string $sku): Product
    {
        return Product::query()->where([
            ['sku', $sku],
            $this->getIsActiveCondition(),
        ])->firstOrFail();
    }

    public function getCategory(Product $product): ?Category
    {
        return Cache::remember(
            $this->getCategoryCacheKey($product->id),
            $this->getDefaultTtl(),
            function () use ($product) {
                return $product->category;
            }
        );
    }

    public function getTags(Product $product): Collection
    {
        return Cache::remember(
            $this->getTagsCacheKey($product->id),
            $this->getDefaultTtl(),
            function () use ($product) {
                return $product->tags;
            }
        );
    }

    public function getColors(Product $product): Collection
    {
        return Cache::remember(
            $this->getColorsCacheKey($product->id),
            $this->getDefaultTtl(),
            function () use ($product) {
                return $product->colors;
            }
        );
    }

    public function getGroup(Product $product): ?Group
    {
        return Cache::remember(
            $this->getGroupCacheKey($product->id),
            $this->getDefaultTtl(),
            function () use ($product) {
                return $product->group;
            }
        );
    }

    public function getProductImages(Product $product): Collection
    {
        return Cache::remember(
            $this->getImagesCacheKey($product->id),
            $this->getDefaultTtl(),
            function () use ($product) {
                return $product->productImages;
            }
        );
    }

    public function getActiveProductReviews(Product $product): Collection
    {
        return Cache::remember(
            $this->getReviewsCacheKey($product->id),
            $this->getDefaultTtl(),
            function () use ($product) {
                return $product->activeProductReviews;
            }
        );
    }
}
