<template>
  <div class="color-varient" v-if="type === 'popup'">
    <template v-for="groupProduct in product.group_products">
      <a v-for="color in groupProduct.colors"
         @click.prevent="$emit('change-product', groupProduct.id)"
         :style="`background: #${color.title};`"
         href="#0"
         class="color-name"
      >
        <span>#{{ color.title }}</span>
      </a>
    </template>
  </div>
  <div class="shop-details-top-color-sky-box" v-else-if="type === 'show'">
    <h4>Цвет:</h4>
    <ul class="varients">
      <template v-for="groupProduct in product.group_products">
        <li>
          <template v-for="color in groupProduct.colors">
            <router-link :to="{name: 'product.show', params: {id: groupProduct.id}}"
                         class="shop-details-top-color-sky-img"
            >
              <div :style="`width: 70px; height: 70px; background: #${color.title}`"></div>
            </router-link>
          </template>
        </li>
      </template>
    </ul>
  </div>
</template>

<script>
export default {
  name: 'ProductGroupIndexComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
