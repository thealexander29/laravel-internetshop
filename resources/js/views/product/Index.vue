<template>
  <main class="overflow-hidden ">
    <!--Start Breadcrumb Style2-->
    <div class="breadcrumb-area" style="background-image: url(http://laravel-internetshop/assets/images/inner-pages/breadcum-bg.png);">
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="breadcrumb-content pb-60 text-center wow fadeInUp animated">
              <h2>Shop Grid</h2>
              <div class="breadcrumb-menu">
                <ul>
                  <li><a href="index.html"><i class="flaticon-home pe-2"></i>Home</a></li>
                  <li> <i class="flaticon-next"></i> </li>
                  <li class="active">Shop Grid</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--End Breadcrumb Style2-->
    <!--Start Product Categories One-->
    <section class="product-categories-one pb-60">
      <div class="container">
        <div class="row wow fadeInUp animated">
          <div class="col-xl-12">
            <div class="product-categories-one__inner">
              <ul>
                <li> <a href="#0" class="img-box">
                  <div class="inner"> <img src="http://laravel-internetshop/assets/images/shop/product-categories-v1-img1.png"
                                           alt="" /> </div>
                </a>
                  <div class="title"> <a href="#0">
                    <h6>Accessories</h6>
                  </a> </div>
                </li>
                <li> <a href="#0" class="img-box">
                  <div class="inner"> <img src="http://laravel-internetshop/assets/images/shop/product-categories-v1-img2.png"
                                           alt="" /> </div>
                </a>
                  <div class="title"> <a href="#0">
                    <h6>Furnitures</h6>
                  </a> </div>
                </li>
                <li> <a href="#0" class="img-box">
                  <div class="inner"> <img src="http://laravel-internetshop/assets/images/shop/product-categories-v1-img3.png"
                                           alt="" /> </div>
                </a>
                  <div class="title"> <a href="#0">
                    <h6>Jewellery</h6>
                  </a> </div>
                </li>
                <li> <a href="#0" class="img-box">
                  <div class="inner"> <img src="http://laravel-internetshop/assets/images/shop/product-categories-v1-img4.png"
                                           alt="" /> </div>
                </a>
                  <div class="title"> <a href="#0">
                    <h6>Shoes</h6>
                  </a> </div>
                </li>
                <li> <a href="#0" class="img-box">
                  <div class="inner"> <img src="http://laravel-internetshop/assets/images/shop/product-categories-v1-img5.png"
                                           alt="" /> </div>
                </a>
                  <div class="title"> <a href="#0">
                    <h6>Electronics</h6>
                  </a> </div>
                </li>
                <li> <a href="#0" class="img-box">
                  <div class="inner"> <img src="http://laravel-internetshop/assets/images/shop/product-categories-v1-img6.png"
                                           alt="" /> </div>
                </a>
                  <div class="title"> <a href="#0">
                    <h6>Fashion</h6>
                  </a> </div>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Product Categories One-->
    <!--Start product-grid-->
    <div class="product-grid pt-60 pb-120">
      <div class="container">
        <div class="row gx-4">
          <div class="col-xl-3 col-lg-4">
            <ProductFilterIndexComponent @apply-filter="(newFilter) => applyFilter(newFilter)"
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
            <div class="row">
              <div class="col-12">
                <div class="tab-content" id="pills-tabContent">
                  <div class="tab-pane fade show active"
                       id="pills-grid"
                       role="tabpanel"
                       aria-labelledby="pills-grid-tab"
                  >
                    <div class="row" v-if="products.length > 0">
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
                                                     @change-product="(id) => getProduct(id)"
                              ></ProductLinksComponent>
                            </div>
                          </div>
                          <div class="products-three-single-content text-center">
                            <ProductCategoryTitleComponent :product="product" :type="type"></ProductCategoryTitleComponent>
                            <ProductTitleComponent :product="product" :type="type"></ProductTitleComponent>
                            <ProductPriceComponent :product="product" :type="type"></ProductPriceComponent>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row" v-else>
                      Результаты не найдены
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
                            <ProductCategoryTitleComponent :product="product" :type="type"></ProductCategoryTitleComponent>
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
                                                       @change-product="(id) => getProduct(id)"
                                ></ProductLinksComponent>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <ProductPopupComponent :product="popupProduct"
                                       @change-popup-product="(id) => getProduct(id)"
                ></ProductPopupComponent>
              </div>
            </div>
            <PaginationIndexComponent :pagination="pagination"
                                      @apply-pagination="(page) => getProducts(page)"
            ></PaginationIndexComponent>
          </div>
        </div>
      </div>
    </div>
    <!--End product-grid-->
  </main>
</template>

<script>
import CartButtonAddProductComponent from "@/components/Cart/Button/AddProduct.vue";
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
  name: 'ProductIndex',
  components: {
    CartButtonAddProductComponent,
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
  mounted() {
    $(document).trigger('changed');
    this.getProducts();
  },
  data() {
    return {
      products: [],
      sort: null,
      filter: [],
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
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    },
    applyFilter(filter) {
      this.filter = filter;
      this.getProducts();
    },
    applySort(sort) {
      this.sort = sort;
      this.getProducts();
    },
    getProduct(id) {
      this.popupProduct = null;
      axios.get(`/api/products/${id}`)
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
