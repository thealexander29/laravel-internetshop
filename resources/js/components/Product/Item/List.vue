<template>
  <div class="col-12">
    <div class="product-grid-two list mt-30 ">
      <div class="product-grid-two__img">
        <ProductImageShowComponent :product="product" :type="type"></ProductImageShowComponent>
        <ProductBadgesComponent :product="product" :type="type"></ProductBadgesComponent>
        <WishlistButtonToggleProductComponent :product="product"
                                              :type="'icon'"
        ></WishlistButtonToggleProductComponent>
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
                                             :tagName="'a'"
                                             :aClassName="'addcart btn--primary style2'"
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

<script>
import CartButtonAddProductComponent from "@/components/Cart/Button/AddProduct.vue";
import ProductBadgesComponent from "@/components/Product/Badges.vue";
import ProductCategoryTitleComponent from "@/components/Product/CategoryTitle.vue";
import ProductDescriptionComponent from "@/components/Product/Description.vue";
import ProductImageShowComponent from "@/components/Product/Image/Show.vue";
import ProductLinksComponent from "@/components/Product/Links.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";
import WishlistButtonToggleProductComponent from "@/components/Wishlist/Button/ToggleProduct.vue";

export default {
  name: 'ProductItemListComponent',
  components: {
    CartButtonAddProductComponent,
    ProductBadgesComponent,
    ProductCategoryTitleComponent,
    ProductDescriptionComponent,
    ProductImageShowComponent,
    ProductLinksComponent,
    ProductPriceComponent,
    ProductTitleComponent,
    WishlistButtonToggleProductComponent
  },
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
