<template>
  <div>
    <template v-if="type === 'popup'">
      <div class="color-varient" v-if="hasColors">
        <template v-for="groupProduct in product.group_products">
          <a v-for="color in groupProduct.colors"
             @click.prevent="$emit('change-product', groupProduct.sku)"
             :style="`background: #${color.rgb_value};`"
             href="#0"
             class="color-name"
          >
            <span>{{ color.title }}</span>
          </a>
        </template>
      </div>
    </template>
    <template v-else-if="type === 'show'">
      <div class="shop-details-top-color-sky-box" v-if="hasColors">
        <h4>Цвет:</h4>
        <ul class="varients">
          <template v-for="groupProduct in product.group_products">
            <li>
              <template v-for="color in groupProduct.colors">
                <ProductUrlComponent :product="groupProduct"
                                     :className="'shop-details-top-color-sky-img'"
                >
                  <div :style="`width: 70px; height: 70px; background: #${color.rgb_value}`"></div>
                </ProductUrlComponent>
              </template>
            </li>
          </template>
        </ul>
      </div>
    </template>
  </div>
</template>

<script>
import ProductUrlComponent from "@/components/Product/Url.vue";

export default {
  name: 'ProductGroupIndexComponent',
  components: {
    ProductUrlComponent
  },
  props: [
    'product',
    'type'
  ],
  data() {
    return {
      hasColors: null,
    }
  },
  mounted() {
    this.getHasColors();
  },
  methods: {
    getHasColors() {
      this.hasColors = false;
      if (this.product.group_products) {
        this.product.group_products.forEach((groupProduct) => {
          if (groupProduct.colors.length > 0) {
            this.hasColors = true;
          }
        });
      }
    }
  }
}
</script>

<style scoped>

</style>
