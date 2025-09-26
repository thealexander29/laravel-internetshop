<template>
  <main v-if="product">
    <!--Start Shop Details Breadcrumb-->
    <div class="shop-details-breadcrumb wow fadeInUp animated overflow-hidden ">
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="shop-details-inner">
              <ul class="shop-details-menu">
                <li><router-link :to="{name: 'main.index'}">Home</router-link></li>
                <li class="active">{{ product.title }}</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--End Shop Details Breadcrumb-->
    <!--Start Shop Details Top-->
    <section class="shop-details-top two ">
      <div class="container">
        <div class="row mt--30">
          <div class="col-xl-6 col-lg-6 mt-30 wow fadeInUp animated">
            <div class="single-product-box one">
              <div class="big-product single-product-one slider-for">
                <div>
                  <div class="single-item">
                    <img :src="product.image_url" alt="" style="max-width: 500px;">
                    <div class="ptag"> <span class="one">-20% </span> </div>
                    <a href="#0" class="love"> <i class="flaticon-like"></i></a>
                  </div>
                </div>
                <div v-for="productImage in product.product_images">
                  <div class="single-item">
                    <img :src="productImage.url" alt="" style="max-width: 500px;">
                    <div class="ptag"> <span class="one">-20% </span> </div>
                    <a href="#0" class="love"> <i class="flaticon-like"></i></a>
                  </div>
                </div>
              </div>
              <div class="navholder">
                <div class="product-slicknav single-product-one-nav slider-nav">
                  <div>
                    <span class="single-item"><img :src="product.image_url" alt=""></span>
                  </div>
                  <div v-for="productImage in product.product_images">
                    <span class="single-item"><img :src="productImage.url" alt=""></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-6 col-lg-6 mt-30 wow fadeInUp animated">
            <div class="shop-details-top-right ">
              <div class="shop-details-top-right-content-box">
                <div class="shop-details-top-review-box">
                  <div class="shop-details-top-review">
                    <ul>
                      <li><i class="flaticon-star-1"></i></li>
                      <li>{{ product.average_rating }}</li>
                    </ul>
                    <p>(Отзывов: {{ product.count_reviews }})</p>
                  </div>
                </div>
                <div class="shop-details-top-title">
                  <h3>{{ product.title }}</h3>
                </div>
                <ul class="shop-details-top-info">
                  <li><span>ID:</span> {{ product.id }}</li>
                </ul>
                <div class="shop-details-top-price-box">
                  <h3>{{ product.price ? '$ ' + product.price : '' }}</h3>
                </div>
                <div class="shop-details-top-color-sky-box">
                  <h4>Color:</h4>
                  <ul class="varients">
                    <template v-for="groupProduct in product.group_products">
                      <li>
                        <a v-for="color in groupProduct.colors"
                           @click.prevent="getProduct(groupProduct.id)"
                           href="#0"
                           class="shop-details-top-color-sky-img"
                        >
                          <div :style="`width: 70px; height: 70px; background: #${color.title}`"></div>
                        </a>
                      </li>
                    </template>
                  </ul>
                </div>
                <div class="product-quantity">
                  <h4>Quantity</h4>
                  <div class="product-quantity-box d-flex align-items-center flex-wrap">
                    <div class="qty mr-2">
                      <div class="qtySelector text-center">
                        <span class="decreaseQty"><i class="flaticon-minus"></i> </span>
                        <input type="number" class="qtyValue" value="1" min="1" :max="product.count" />
                        <span class="increaseQty"> <i class="flaticon-plus"></i> </span>
                      </div>
                    </div>
                    <div v-if="product.count > 0" class="product-quantity-check"> <i class="flaticon-select"></i>
                      <p>In Stock</p>
                    </div>
                  </div>
                </div>
                <div class="shop-details-top-order-now"> <i class="flaticon-point"></i>
                  <p>Order Now, Only {{ product.count }} Left !</p>
                </div>
                <div class="shop-details-top-cart-box-btn">
                  <AddProductComponent :product="product" :type="'show'"></AddProductComponent>
                </div>
                <ul class="shop-details-top-category-tags">
                  <li v-if="product.category.title">Category: <span>{{ product.category.title }}</span></li>
                  <li>Tags: <span><template v-for="tag in product.tags">{{ tag.title }}&nbsp;</template></span></li>
                </ul>
                <ul class="shop-details-top-feature">
                  <li>
                    <div class="icon"> <i class="flaticon-portfolio"></i> </div>
                    <div class="text">
                      <p>Money back guarantee</p>
                    </div>
                  </li>
                  <li>
                    <div class="icon"> <i class="flaticon-truck"></i> </div>
                    <div class="text">
                      <p>Free Shipping & Return</p>
                    </div>
                  </li>
                  <li>
                    <div class="icon"> <i class="flaticon-security"></i> </div>
                    <div class="text">
                      <p>Comportable Support</p>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Shop Details Top-->
    <!-- productdrescription-tabStart -->
    <section class="product pt-60 pb-60 wow fadeInUp overflow-hidden ">
      <div class="container">
        <div class="row wow fadeInUp animated">
          <div class="col-12">
            <ul class="nav product-details-nav nav-one nav-pills justify-content-center" id="pills-tab-two"
                role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active"
                        id="pills-description-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#pills-description"
                        type="button"
                        role="tab"
                        aria-controls="pills-description"
                        aria-selected="true"
                >Описание</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link"
                        id="pills-content-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#pills-content"
                        type="button" role="tab"
                        aria-controls="pills-content"
                        aria-selected="false"
                >Контент</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link"
                        id="pills-review-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#pills-review"
                        type="button" role="tab"
                        aria-controls="pills-review"
                        aria-selected="false"
                >Отзывы</button>
              </li>
            </ul>
          </div>
        </div>
        <div class="row wow fadeInUp animated">
          <div class="tab-content" id="pills-tabContent-two">
            <div class="tab-pane fade show active"
                 id="pills-description"
                 role="tabpanel"
                 aria-labelledby="pills-description-tab"
            >
              <div class="product-drescription">
                {{ product.description }}
              </div>
            </div>
            <div class="tab-pane fade"
                 id="pills-content"
                 role="tabpanel"
                 aria-labelledby="pills-content-tab"
            >
              <div class="product-drescription">
                {{ product.content }}
              </div>
            </div>
            <div class="tab-pane fade"
                 id="pills-review"
                 role="tabpanel"
                 aria-labelledby="pills-review-tab"
            >
              <div class="product-drescription">
                <ProductReviewIndexComponent :product="product"></ProductReviewIndexComponent>
                <ProductReviewCreateOrEditComponent :product="product"></ProductReviewCreateOrEditComponent>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section> <!-- productdrescription-tab End -->
  </main>
</template>

<script>
import AddProductComponent from "@/components/Cart/AddProduct.vue";
import ProductReviewIndexComponent from "@/components/ProductReview/Index.vue";
import ProductReviewCreateOrEditComponent from "@/components/ProductReview/CreateOrEdit.vue";
export default {
  name: 'ProductShow',
  components: {AddProductComponent, ProductReviewIndexComponent, ProductReviewCreateOrEditComponent},
  mounted() {
    $(document).trigger('changed');
    this.getProduct();
  },
  data() {
    return {
      product: null,
    }
  },
  methods: {
    getProduct(id = `${this.$route.params.id}`) {
      this.product = null;
      this.axios.get('/api/products/' + id)
      .then( res => {
        console.log(res);
        this.product = res.data.data ?? [];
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
