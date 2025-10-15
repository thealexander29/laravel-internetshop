<template>
  <div class="ratting" v-if="type === 'popup'">
    <i class="flaticon-star-1"></i> {{ product.average_rating }}
    <span>(Отзывов: {{ product.count_reviews }})</span>
  </div>
  <div class="shop-details-top-review-box" v-else-if="type === 'show'">
    <div class="shop-details-top-review">
      <ul>
        <li><i class="flaticon-star-1"></i></li>
        <li>{{ product.average_rating }}</li>
      </ul>
      <p>(Отзывов: {{ product.count_reviews }})</p>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductReviewCountComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
