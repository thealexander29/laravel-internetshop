<template>
  <main class="overflow-hidden">
    <!-- Banner Start -->
    <BannerIndexComponent :type="type"></BannerIndexComponent>
    <!-- Banner End -->
    <!-- Categories tab Start -->
    <ProductMainTabsComponent :type="type"
                              @change-product="(sku) => getProduct(sku)"
    ></ProductMainTabsComponent>
    <!-- Categories tab End -->
    <!-- categories-one Start -->
    <section class="categories-one mt-60 mb-60 position-relative">
      <div class="container pt-120 pb-120 ">
        <div class="row justify-content-lg-between justify-content-center align-items-center">
          <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-10 mt--30">
            <div class="categories-one__content mt-30 ">
              <div class="section-title categories-one__sec-title text-lg-start text-center">
                <div class="tagline wow fadeInUp">
                  <h5>Shop By</h5>
                </div>
                <h2 class="title wow fadeInUp">Our Categories</h2>
                <p>On the other hand, we denounce with righteous dislike men who are so beguiled and
                  demoralized by the charms that they cannot foresee the pain and trouble...</p>
                <div class="button-box wow fadeInUp"> <a href="shop-grid.html"
                                                         class="btn--primary style2">View All Products</a> </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6 mt--30">
            <div class="row justify-content-center">
              <div class="col-sm-6 mt-30 col-8 text-center ">
                <div class="categories-one__thumb wow fadeInLeft animated"> <img
                  src="http://laravel-internetshop/assets/images/categories/categories-v1-img1.jpg" alt="">
                  <div class="text">
                    <h2><a href="shop-grid.html">Men</a></h2>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 mt-30 col-8 text-center ">
                <div class="categories-one__thumb wow fadeInRight animated"> <img
                  src="http://laravel-internetshop/assets/images/categories/categories-v1-img2.jpg" alt="">
                  <div class="text">
                    <h2><a href="shop-grid.html">Women</a></h2>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <BannerIndexComponent :type="'tile'"></BannerIndexComponent>
    </section> <!-- categories-one End -->
    <!-- products-grid Start -->
    <ProductMainGridComponent :type="type"
                              @change-product="(sku) => getProduct(sku)"
    ></ProductMainGridComponent>
    <!-- products-grid End -->
    <!-- Upcoming Product Start -->
    <BannerIndexComponent :type="'new_item'"></BannerIndexComponent>
    <!-- Upcoming Product End -->
    <!-- gallary-one Start -->
    <BannerIndexComponent :type="'section'"></BannerIndexComponent>
    <!-- gallary-one End -->
    <!-- feature-aurthor Start -->
    <BannerIndexComponent :type="'author'"></BannerIndexComponent>
    <!-- feature-aurthor End -->
    <!-- review-one Start -->
    <section class="review-one pt-60 pb-60">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="review-one__section-head text-center wow fadeInUp animated">
              <div class="title">
                <h2>What Client’s Say</h2>
              </div>
              <p>Over 10000 Reviews</p>
            </div>
          </div>
          <div class="col-12 wow fadeInUp animated">
            <div class="reviewOneSlider owl-carousel">
              <div class="review-one__single-review">
                <div class="review-one__single-content">
                  <div class="review-one__aurthor">
                    <div class="thumb"> <img src="http://laravel-internetshop/assets/images/testimonial/testimonial-v1-1.png"
                                             alt=""> </div> <span class="quate"> <i
                    class="flaticon-right-quotes-symbol"></i> </span>
                  </div>
                  <div class="review-one__review-text">
                    <p> “Quickly explot worldwide leadership long-term high-impact "outside the box
                      thinking. Quickly network synergistic enterprise customer service” </p>
                    <h4> <a href="#0">Ana Fleming </a> </h4> <span> Web Developer</span>
                  </div>
                </div>
              </div>
              <div class="review-one__single-review">
                <div class="review-one__single-content">
                  <div class="review-one__aurthor">
                    <div class="thumb"> <img src="http://laravel-internetshop/assets/images/testimonial/testimonial-v1-2.png"
                                             alt=""> </div> <span class="quate"> <i
                    class="flaticon-right-quotes-symbol"></i> </span>
                  </div>
                  <div class="review-one__review-text">
                    <p> “Quickly explot worldwide leadership long-term high-impact "outside the box
                      thinking. Quickly network synergistic enterprise customer service” </p>
                    <h4> <a href="#0">Elaine Hayes</a> </h4> <span>UI/UX Designer </span>
                  </div>
                </div>
              </div>
              <div class="review-one__single-review">
                <div class="review-one__single-content">
                  <div class="review-one__aurthor">
                    <div class="thumb"> <img src="http://laravel-internetshop/assets/images/testimonial/testimonial-v1-3.png"
                                             alt=""> </div> <span class="quate"> <i
                    class="flaticon-right-quotes-symbol"></i> </span>
                  </div>
                  <div class="review-one__review-text">
                    <p> “Quickly explot worldwide leadership long-term high-impact "outside the box
                      thinking. Quickly network synergistic enterprise customer service” </p>
                    <h4> <a href="#0">Jane Young </a> </h4> <span>Web Engineer </span>
                  </div>
                </div>
              </div>
              <div class="review-one__single-review">
                <div class="review-one__single-content">
                  <div class="review-one__aurthor">
                    <div class="thumb"> <img src="http://laravel-internetshop/assets/images/testimonial/testimonial-v1-2.png"
                                             alt=""> </div> <span class="quate"> <i
                    class="flaticon-right-quotes-symbol"></i> </span>
                  </div>
                  <div class="review-one__review-text">
                    <p> “Quickly explot worldwide leadership long-term high-impact "outside the box
                      thinking. Quickly network synergistic enterprise customer service” </p>
                    <h4> <a href="#0">Kim Douglas </a> </h4> <span>React Developer</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <ProductPopupComponent :product="popupProduct"
                           @change-popup-product="(sku) => getProduct(sku)"
    ></ProductPopupComponent>
  </main>
</template>

<script>
import BannerIndexComponent from "@/components/Banner/Index.vue";
import ProductMainGridComponent from "@/components/Product/Main/Grid.vue";
import ProductMainTabsComponent from "@/components/Product/Main/Tabs.vue";
import ProductPopupComponent from "@/components/Product/Popup.vue";

export default {
  name: 'MainIndex',
  components: {
    BannerIndexComponent,
    ProductMainGridComponent,
    ProductMainTabsComponent,
    ProductPopupComponent
  },
  data() {
    return {
      popupProduct: null,
      type: 'main',
    }
  },
  methods: {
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
