<template>
  <div class="product-grid pt-60 pb-120" v-if="productsLoaded">
    <div class="container">
      <div class="row gx-4">
        <div class="col-xl-3 col-lg-4">
          <ProductFilterIndexComponent :categoryId="categoryId"
                                       @apply-filter="(newFilter) => applyFilter(newFilter)"
          ></ProductFilterIndexComponent>
        </div>
        <div class="col-xl-9 col-lg-8">
          <div class="row">
            <div class="col-xl-12">
              <div class="shop-grid-page-top-info p-0 justify-content-md-between justify-content-center">
                <PaginationCounterComponent :pagination="pagination"></PaginationCounterComponent>
                <div class="right-box justify-content-md-between justify-content-center wow fadeInUp animated">
                  <ProductSortIndexComponent @apply-sort="(newSort) => applySort(newSort)"
                  ></ProductSortIndexComponent>
                  <div class="product-view-style d-flex justify-content-md-between justify-content-center">
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                      <li class="nav-item" role="presentation">
                        <button class="nav-link active"
                                id="pills-grid-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#pills-grid"
                                type="button"
                                role="tab"
                                aria-selected="true"
                        >
                          <i class="flaticon-grid"></i>
                        </button>
                      </li>
                      <li class="nav-item" role="presentation">
                        <button class="nav-link"
                                id="pills-list-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#pills-list"
                                type="button"
                                role="tab"
                                aria-selected="false"
                        >
                          <i class="flaticon-list"></i>
                        </button>
                      </li>
                    </ul>
                    <button class="slidebarfilter d-lg-none d-flex"><i class="flaticon-edit"></i></button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row" v-if="products.length > 0">
            <div class="col-12">
              <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active"
                     id="pills-grid"
                     role="tabpanel"
                     aria-labelledby="pills-grid-tab"
                >
                  <div class="row">
                    <div v-for="product in products" class="col-xl-4 col-lg-6 col-6 ">
                      <div class="products-three-single w-100  mt-30">
                        <div class="products-three-single-img">
                          <ProductImageShowComponent :product="product" :type="type"></ProductImageShowComponent>
                          <ProductBadgesComponent :product="product" :type="type"></ProductBadgesComponent>
                          <CartButtonAddProductComponent :product="product"
                                                         :type="type"
                          ></CartButtonAddProductComponent>
                          <div class="products-grid__usefull-links">
                            <ProductLinksComponent :product="product"
                                                   :type="type"
                                                   @change-product="(sku) => getProduct(sku)"
                            ></ProductLinksComponent>
                          </div>
                        </div>
                        <div class="products-three-single-content text-center">
                          <ProductCategoryTitleComponent :product="product"
                                                         :type="type"
                          ></ProductCategoryTitleComponent>
                          <ProductTitleComponent :product="product" :type="type"></ProductTitleComponent>
                          <ProductPriceComponent :product="product" :type="type"></ProductPriceComponent>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="tab-pane fade"
                     id="pills-list"
                     role="tabpanel"
                     aria-labelledby="pills-list-tab"
                >
                  <div class="row ">
                    <div class="col-12" v-for="product in products">
                      <div class="product-grid-two list mt-30 ">
                        <div class="product-grid-two__img">
                          <ProductImageShowComponent :product="product" :type="type"></ProductImageShowComponent>
                          <ProductBadgesComponent :product="product" :type="type"></ProductBadgesComponent>
                        </div>
                        <div class="product-grid-two-content text-center">
                          <ProductCategoryTitleComponent :product="product"
                                                         :type="type"
                          ></ProductCategoryTitleComponent>
                          <ProductTitleComponent :product="product" :type="type"></ProductTitleComponent>
                          <ProductPriceComponent :product="product" :type="type"></ProductPriceComponent>
                          <ProductDescriptionComponent :product="product" :type="type"></ProductDescriptionComponent>
                          <div class="product-grid-two__overlay-box">
                            <div class="title">
                              <h6>
                                <CartButtonAddProductComponent :product="product"
                                                               :type="type"
                                ></CartButtonAddProductComponent>
                              </h6>
                            </div>
                            <div class="icon">
                              <ProductLinksComponent :product="product"
                                                     :type="type"
                                                     @change-product="(sku) => getProduct(sku)"
                              ></ProductLinksComponent>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row" v-else>
            <h5>Результаты не найдены</h5>
          </div>
          <PaginationIndexComponent :pagination="pagination"
                                    @apply-pagination="(page) => getProducts(page)"
          ></PaginationIndexComponent>
        </div>
      </div>
    </div>
  </div>
  <ProductPopupComponent :product="popupProduct"
                         @change-popup-product="(sku) => getProduct(sku)"
  ></ProductPopupComponent>
</template>

<script>
import CartButtonAddProductComponent from "@/components/Cart/Button/AddProduct.vue";
import CategoryIndexComponent from "@/components/Category/Index.vue";
import PaginationCounterComponent from "@/components/Pagination/Counter.vue";
import PaginationIndexComponent from "@/components/Pagination/Index.vue";
import ProductBadgesComponent from "@/components/Product/Badges.vue";
import ProductCategoryTitleComponent from "@/components/Product/CategoryTitle.vue";
import ProductDescriptionComponent from "@/components/Product/Description.vue";
import ProductFilterIndexComponent from "@/components/Product/Filter/Index.vue";
import ProductImageShowComponent from "@/components/Product/Image/Show.vue";
import ProductLinksComponent from "@/components/Product/Links.vue";
import ProductPopupComponent from "@/components/Product/Popup.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductSortIndexComponent from "@/components/Product/Sort/Index.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";

export default {
  name: 'ProductIndexComponent',
  components: {
    CartButtonAddProductComponent,
    CategoryIndexComponent,
    PaginationCounterComponent,
    PaginationIndexComponent,
    ProductBadgesComponent,
    ProductCategoryTitleComponent,
    ProductDescriptionComponent,
    ProductFilterIndexComponent,
    ProductImageShowComponent,
    ProductLinksComponent,
    ProductPopupComponent,
    ProductPriceComponent,
    ProductSortIndexComponent,
    ProductTitleComponent
  },
  props: [
    'categoryId'
  ],
  mounted() {
    this.getProducts();
  },
  data() {
    return {
      productsLoaded: false,
      products: [],
      sort: null,
      defaultFilterCategory: this.categoryId ? [this.categoryId] : [],
      filter: {
        categories: this.categoryId ? [this.categoryId] : [],
        colors: [],
        prices: [],
        tags: [],
        new: false,
        hit: false,
        sale: false,
        available: false,
      },
      pagination: null,
      popupProduct: null,
      type: 'index',
    }
  },
  methods: {
    getProducts(page = 1) {
      axios.post('/api/products', {
        'categories': this.filter.categories ?? [],
        'colors': this.filter.colors ?? [],
        'prices': this.filter.prices ?? [],
        'tags': this.filter.tags ?? [],
        'new': this.filter.new ?? false,
        'hit': this.filter.hit ?? false,
        'sale': this.filter.sale ?? false,
        'available': this.filter.available ?? false,
        'sort': this.sort,
        'page': page
      })
      .then( res => {
        console.log(res);
        this.products = res.data.data ?? [];
        this.pagination = res.data.meta ?? [];
        if (this.productsLoaded === false) {
          this.productsLoaded = true;
        }
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    },
    applyFilter(filter) {
      this.filter = {
        categories: filter.categories.length > 0 ? filter.categories : this.defaultFilterCategory,
        colors: filter.colors ?? [],
        prices: filter.prices ?? [],
        tags: filter.tags ?? [],
        new: filter.new ?? false,
        hit: filter.hit ?? false,
        sale: filter.sale ?? false,
        available: filter.available ?? false,
      };
      this.getProducts();
    },
    applySort(sort) {
      this.sort = sort;
      this.getProducts();
    },
    getProduct(sku) {
      this.popupProduct = null;
      axios.get(`/api/products/${sku}`)
      .then( res => {
        console.log(res);
        this.popupProduct = res.data.data ?? [];
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    }
  }
}
</script>

<style scoped>

</style>
