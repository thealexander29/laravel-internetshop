<template>
  <div>
    <template v-if="banner.button_url">
      <a :href="`${banner.button_url}`" :class="`${className}`">
        <slot />
      </a>
    </template>
    <template v-else-if="banner.product && banner.product.sku">
      <router-link :to="{name: 'product.show', params: {sku: banner.product.sku}}"
                   :class="`${className}`"
      >
        <slot />
      </router-link>
    </template>
    <template v-else-if="banner.category && banner.category.code">
      <router-link :to="{name: 'category.show', params: {code: banner.category.code}}"
                   :class="`${className}`"
      >
        <slot />
      </router-link>
    </template>
    <template v-else>
      <slot />
    </template>
  </div>
</template>

<script>
export default {
  name: 'BannerUrlComponent',
  props: [
    'banner',
    'className'
  ]
}
</script>

<style scoped>

</style>
