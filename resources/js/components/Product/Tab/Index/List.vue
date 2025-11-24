<template>
  <div class="row">
    <template v-for="product in products">
      <div class="col-12">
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
                                       @change-product="(sku) => $emit('change-product', sku)"
                ></ProductLinksComponent>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import CartButtonAddProductComponent from "@/components/Cart/Button/AddProduct.vue";
import ProductBadgesComponent from "@/components/Product/Badges.vue";
import ProductCategoryTitleComponent from "@/components/Product/CategoryTitle.vue";
import ProductDescriptionComponent from "@/components/Product/Description.vue";
import ProductImageShowComponent from "@/components/Product/Image/Show.vue";
import ProductLinksComponent from "@/components/Product/Links.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";

export default {
  name: 'ProductTabIndexListComponent',
  components: {
    CartButtonAddProductComponent,
    ProductBadgesComponent,
    ProductCategoryTitleComponent,
    ProductDescriptionComponent,
    ProductImageShowComponent,
    ProductLinksComponent,
    ProductPriceComponent,
    ProductTitleComponent
  },
  props: [
    'products',
    'type'
  ]
}
</script>

<style scoped>

</style>
