<template>
  <div>
    <template v-if="banner.button_url">
      <a :href="`${banner.button_url}`" :class="`${className}`">
        <slot />
      </a>
    </template>
    <template v-else-if="banner.product && banner.product.sku">
      <ProductUrlComponent :product="banner.product"
                           :className="className"
      >
        <slot />
      </ProductUrlComponent>
    </template>
    <template v-else-if="banner.category && banner.category.code">
      <CategoryUrlComponent :category="banner.category"
                            :className="className"
      >
        <slot />
      </CategoryUrlComponent>
    </template>
    <template v-else>
      <slot />
    </template>
  </div>
</template>

<script>
import CategoryUrlComponent from "@/components/Category/Url.vue";
import ProductUrlComponent from "@/components/Product/Url.vue";

export default {
  name: 'BannerUrlComponent',
  components: {
    CategoryUrlComponent,
    ProductUrlComponent
  },
  props: [
    'banner',
    'className'
  ]
}
</script>

<style scoped>

</style>
