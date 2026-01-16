<template>
  <template v-if="type === 'show' || type === 'popup'">
    <div class="shop-details-top-cart-box-btn wishlist-box-btn">
      <button @click.prevent="toggleToWishlist"
              :class="`btn--primary ${productsInWishlist[product.id] ? 'show-in-wishlist' : ''}`"
              type="submit"
      >{{ this.dynamicButtonText }}</button>
    </div>
  </template>
  <template v-else-if="type === 'mobile'">
    <div class="wishlist-mobile-button">
      <a @click.prevent="toggleToWishlist"
         href="#"
         :class="`love ${productsInWishlist[product.id] ? 'mobile-in-wishlist' : ''}`"
      >
        <i class="flaticon-like"></i>
      </a>
    </div>
  </template>
  <template v-else-if="type === 'links'">
    <div class="wishlist-links-button">
      <a @click.prevent="toggleToWishlist"
         href="#"
         :class="productsInWishlist[product.id] ? 'links-in-wishlist' : ''"
      >
        <i class="flaticon-heart"></i>
        <span>Избранное</span>
      </a>
    </div>
  </template>
</template>

<script>
import Wishlist from '@/wishlist.js';

export default {
  name: 'WishlistButtonAddProductComponent',
  props: [
    'product',
    'type'
  ],
  data() {
    return {
      productsInWishlist: [],
      dynamicButtonText: 'В избранное',
    }
  },
  mounted() {
    this.checkWishlist();
  },
  methods: {
    checkWishlist() {
      this.productsInWishlist = Wishlist.getProductsInWishlist();
      this.dynamicButtonText = this.productsInWishlist[this.product.id] ? 'В избранном' : 'В избранное';
    },
    toggleToWishlist() {
      if (Wishlist.hasProduct(this.product)) {
        Wishlist.removeProduct(this.product);
      } else {
        Wishlist.addProduct(this.product);
      }
      this.checkWishlist();
    }
  }
}
</script>

<style scoped>
.love {
  color: var(--thm-black);
}
.mobile-in-wishlist {
  color: var(--thm-base);
}
.show-in-wishlist, .links-in-wishlist {
  background: var(--thm-base);
  color: var(--thm-white);
  border-color: var(--thm-base);
}
.wishlist-box-btn {
  margin: 20px 0;
}
.wishlist-mobile-button {
  position: absolute;
  top: 8px;
  right: 8px;
  display: -webkit-box;
  display: -ms-flexbox;
  display: flex;
  -webkit-box-orient: vertical;
  -webkit-box-direction: normal;
  -ms-flex-direction: column;
  flex-direction: column;
  z-index: 2;
}
@media (min-width: 992px) {
  .wishlist-mobile-button {
    display: none !important;
  }
}
@media (max-width: 992px) {
  .wishlist-links-button {
    display: none !important;
  }
}
</style>
