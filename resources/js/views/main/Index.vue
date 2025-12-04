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
      <BannerIndexComponent :type="'catalog'"></BannerIndexComponent>
      <BannerIndexComponent :type="'tile'"></BannerIndexComponent>
    </section>
    <!-- categories-one End -->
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
    <ProductReviewMainComponent></ProductReviewMainComponent>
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
import ProductReviewMainComponent from "@/components/ProductReview/Main.vue";

export default {
  name: 'MainIndex',
  components: {
    BannerIndexComponent,
    ProductMainGridComponent,
    ProductMainTabsComponent,
    ProductPopupComponent,
    ProductReviewMainComponent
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
