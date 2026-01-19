<template>
  <main v-if="product">
    <!--Start Shop Details Breadcrumb-->
    <div class="shop-details-breadcrumb wow fadeInUp animated overflow-hidden ">
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="shop-details-inner">
              <ul class="shop-details-menu">
                <li>
                  <router-link :to="{name: 'main.index'}">Главная</router-link>
                </li>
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
          <ProductImageIndexComponent :product="product" :type="type"></ProductImageIndexComponent>
          <div class="col-xl-6 col-lg-6 mt-30 wow fadeInUp animated">
            <div class="shop-details-top-right ">
              <div class="shop-details-top-right-content-box">
                <ProductReviewCountComponent :product="product" :type="type"></ProductReviewCountComponent>
                <ProductTitleComponent :product="product" :type="type"></ProductTitleComponent>
                <ProductAttributesComponent :product="product" :type="type"></ProductAttributesComponent>
                <ProductPriceComponent :product="product" :type="type"></ProductPriceComponent>
                <ProductGroupIndexComponent :product="product"
                                            :type="type"
                                            @change-product="(productId) => getProduct(productId)"
                ></ProductGroupIndexComponent>
                <ProductAddToCartComponent :product="product" :type="type"></ProductAddToCartComponent>
                <WishlistButtonToggleProductComponent :product="product"
                                                      :type="'button'"
                ></WishlistButtonToggleProductComponent>
                <ProductElementsComponent :product="product" :type="type"></ProductElementsComponent>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Shop Details Top-->
    <ProductTabShowComponent :product="product"></ProductTabShowComponent>
  </main>
</template>

<script>
import ProductAddToCartComponent from "@/components/Product/AddToCart.vue";
import ProductAttributesComponent from "@/components/Product/Attributes.vue";
import ProductElementsComponent from "@/components/Product/Elements.vue";
import ProductGroupIndexComponent from "@/components/Product/Group/Index.vue";
import ProductImageIndexComponent from "@/components/Product/Image/Index.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductReviewCountComponent from "@/components/ProductReview/Count.vue";
import ProductTabShowComponent from "@/components/Product/Tab/Show.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";
import WishlistButtonToggleProductComponent from "@/components/Wishlist/Button/ToggleProduct.vue";

export default {
  name: 'ProductShow',
  components: {
    ProductAddToCartComponent,
    ProductAttributesComponent,
    ProductElementsComponent,
    ProductGroupIndexComponent,
    ProductImageIndexComponent,
    ProductPriceComponent,
    ProductReviewCountComponent,
    ProductTabShowComponent,
    ProductTitleComponent,
    WishlistButtonToggleProductComponent
  },
  mounted() {
    $(document).trigger('changed');
    this.getProduct();
  },
  data() {
    return {
      product: null,
      type: 'show',
    }
  },
  methods: {
    getProduct(sku = `${this.$route.params.sku}`) {
      this.product = null;
      axios.get('/api/products/' + sku)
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
