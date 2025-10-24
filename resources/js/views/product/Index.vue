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
            <div class="shop-grid-sidebar"> <button class="remove-sidebar d-lg-none d-block"> <i
                class="flaticon-cross"> </i> </button>
              <div class="sidebar-holder">
                <div class="single-sidebar-box mt-30 wow fadeInUp animated ">
                  <h4>Категория</h4>
                  <div class="checkbox-item">
                    <form>
                      <div v-for="category in filterList.categories"
                           class="form-group"
                      >
                        <input type="checkbox"
                               v-model="categories"
                               :id="`category-${category.id}`"
                               :value="category.id"
                        >
                        <label :for="`category-${category.id}`">{{ category.title }}</label>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="single-sidebar-box mt-30 wow fadeInUp animated">
                  <h4>Цвет</h4>
                  <ul class="color-option">
                    <li v-for="color in filterList.colors">
                      <a href="#0"
                         class="color-option-single"
                         :style="`background: #${color.title};`"
                         @click.prevent="toggleColor(color.id)"
                      >
                        <span>{{ color.title }}</span>
                      </a>
                    </li>
                  </ul>
                </div>
                <div class="single-sidebar-box mt-30 wow fadeInUp animated">
                  <h4>Теги</h4>
                  <ul class="popular-tag">
                    <li v-for="tag in filterList.tags">
                      <a href="#0"
                         @click.prevent="toggleTag(tag.id)"
                      >{{ tag.title }}</a>
                    </li>
                  </ul>
                </div>
                <div class="single-sidebar-box mt-30 wow fadeInUp animated pb-0 border-bottom-0 ">
                  <h4>Цена</h4>
                  <div class="slider-box">
                    <div id="price-range" class="slider"></div>
                    <div class="output-price">
                      <label for="priceRange">Price:</label>
                      <input type="text" id="priceRange" readonly>
                    </div>
                    <button class="filterbtn"
                            type="submit"
                            @click.prevent="filterProducts"
                    >Фильтровать</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-9 col-lg-8">
            <div class="row">
              <div class="col-xl-12">
                <div class="shop-grid-page-top-info p-0 justify-content-md-between justify-content-center">
                  <div class="left-box wow fadeInUp animated">
                    <p v-if="pagination">Показано {{ pagination.from ?? 0 }} - {{ pagination.to ?? 0 }} из {{ pagination.total ?? 0 }}</p>
                  </div>
                  <div class="right-box justify-content-md-between justify-content-center wow fadeInUp animated">
                    <div class="short-by" v-if="sortList">
                      <div class="select-box">
                        <div class="sort-select">
                          <select class="wide" name="sort" @click.prevent="getProducts()">
                            <template v-for="(sortTitle, sortValue) in sortList">
                              <option :value="`${sortValue}`">{{ sortTitle }}</option>
                            </template>
                          </select>
                        </div>
                      </div>
                    </div>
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
                            <CartAddProductComponent :product="product" :type="type"></CartAddProductComponent>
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
                                  <CartAddProductComponent :product="product" :type="type"></CartAddProductComponent>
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
            <div class="row" v-if="pagination && pagination.last_page > 1">
              <div class="col-12 d-flex justify-content-center wow fadeInUp animated">
                <ul class="pagination text-center">
                  <li class="next" v-if="pagination.current_page !== 1">
                    <a href="#0"
                       @click.prevent="getProducts(pagination.current_page - 1)"
                    ><i class="flaticon-left-arrows" aria-hidden="true"></i></a>
                  </li>
                  <li v-for="link in pagination.links">
                    <template v-if="Number(link.label)
                                  && Math.abs(pagination.current_page - link.label) < paginationStep
                                  || Number(link.label) === 1
                                  || Number(link.label) === pagination.last_page
                              "
                    >
                      <a href="#0"
                         @click.prevent="getProducts(link.label)"
                         :class="link.active ? 'active' : ''"
                      >{{ link.label }}</a>
                    </template>
                    <template v-if="Number(link.label)
                                  && Math.abs(pagination.current_page - link.label) === paginationStep
                                  && (Number(link.label) > pagination.current_page
                                    || pagination.current_page - paginationStep !== 1)
                                  && (Number(link.label) < pagination.current_page
                                    || pagination.current_page + paginationStep !== pagination.last_page)
                              "
                    >
                      <li><a href="#0">...</a></li>
                    </template>
                  </li>
                  <li class="next" v-if="pagination.current_page !== pagination.last_page">
                    <a href="#0"
                       @click.prevent="getProducts(pagination.current_page + 1)"
                    ><i class="flaticon-next-1" aria-hidden="true"></i></a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--End product-grid-->
  </main>
</template>

<script>
import CartAddProductComponent from "@/components/Cart/AddProduct.vue";
import ProductBadgesComponent from "@/components/Product/Badges.vue";
import ProductCategoryTitleComponent from "@/components/Product/CategoryTitle.vue";
import ProductDescriptionComponent from "@/components/Product/Description.vue";
import ProductImageShowComponent from "@/components/Product/Image/Show.vue";
import ProductLinksComponent from "@/components/Product/Links.vue";
import ProductPopupComponent from "@/components/Product/Popup.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";

export default {
  name: 'ProductIndex',
  components: {
    CartAddProductComponent,
    ProductBadgesComponent,
    ProductCategoryTitleComponent,
    ProductDescriptionComponent,
    ProductImageShowComponent,
    ProductLinksComponent,
    ProductPopupComponent,
    ProductPriceComponent,
    ProductTitleComponent
  },
  mounted() {
    $(document).trigger('changed');
    this.getProducts();
    this.getFilterList();
    this.getSortList();
  },
  data() {
    return {
      products: [],
      filterList: [],
      sortList: [],
      sort: null,
      categories: [],
      colors: [],
      prices: [],
      tags: [],
      pagination: null,
      paginationStep: 3,
      popupProduct: null,
      type: 'index',
    }
  },
  methods: {
    getProducts(page = 1) {
      this.setSort();
      axios.post('/api/products', {
        'categories': this.categories,
        'colors': this.colors,
        'prices': this.prices,
        'tags': this.tags,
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
    setSort() {
      const sort = $('select[name="sort"]').val();
      if (sort) {
        this.sort = sort;
      }
    },
    getFilterList() {
      axios.get('/api/products/filters')
      .then( res => {
        console.log(res);
        this.filterList = res.data ?? [];
        this.filterPrice(this.filterList.price.min, this.filterList.price.max);
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    },
    filterPrice(minPrice, maxPrice) {
      const priceRange = $("#price-range");
      if (priceRange.length === 0) {
        return;
      }
      priceRange.slider({
        range: true,
        min: minPrice,
        max: maxPrice,
        values: [minPrice, maxPrice],
        slide: function (event, ui) {
          $("#priceRange").val("$" + ui.values[0] + " - $" + ui.values[1]);
        }
      });
      $("#priceRange").val("$" + priceRange.slider("values", 0) + " - $" + priceRange.slider("values", 1));
    },
    filterProducts() {
      const priceRange = $("#priceRange").val();
      this.prices = priceRange.replace(/[\s+]|[$]/g, '').split('-');
      this.getProducts();
    },
    toggleColor(id) {
      if (this.colors.includes(id)) {
        this.colors = this.colors.filter(elem => {
          return elem !== id;
        });
      } else {
        this.colors.push(id);
      }
    },
    toggleTag(id) {
      if (this.tags.includes(id)) {
        this.tags = this.tags.filter(elem => {
          return elem !== id;
        });
      } else {
        this.tags.push(id);
      }
    },
    getSortList() {
      const component = this;
      $(document).on('click', '.nice-select .option:not(.disabled)', function(event) {
        $('select[name="sort"]').val($(this).attr('data-value'));
        component.getProducts();
      });
      axios.get('/api/products/sorts')
      .then( res => {
        console.log(res);
        this.sortList = res.data ?? [];
      })
      .finally(v => {
        $('select').niceSelect('update');
        $(document).trigger('changed');
      })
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
