<template>
  <div>
    <div class="upcoming-item__thumb wow fadeInLeft animated">
      <ProductImageShowComponent :product="product" :type="typeBackground"></ProductImageShowComponent>
    </div>
    <div class="upcoming-item__info wow fadeInRight animated">
      <ProductImageShowComponent :product="product" :type="type"></ProductImageShowComponent>
      <div class="content">
        <ProductReviewCountComponent :product="product" :type="type"></ProductReviewCountComponent>
        <ProductTitleComponent :product="product" :type="type"></ProductTitleComponent>
      </div>
    </div>
  </div>
</template>

<script>
import ProductImageShowComponent from "@/components/Product/Image/Show.vue";
import ProductReviewCountComponent from "@/components/ProductReview/Count.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";

export default {
  name: 'ProductItemNewComponent',
  components: {
    ProductImageShowComponent,
    ProductReviewCountComponent,
    ProductTitleComponent
  },
  props: [
    'product'
  ],
  data() {
    return {
      type: 'new',
      typeBackground: 'new_background',
    }
  }
}
</script>

<style scoped>

</style>
