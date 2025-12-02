<template>
  <template v-if="type === 'popup' || type === 'main' || type === 'new'">
    <div class="ratting">
      <i class="flaticon-star-1"></i> {{ product.average_rating }}
      <span>(Отзывов: {{ product.count_reviews }})</span>
    </div>
  </template>
  <template v-else-if="type === 'show'">
    <div class="shop-details-top-review-box">
      <div class="shop-details-top-review">
        <ul>
          <li><i class="flaticon-star-1"></i></li>
          <li>{{ product.average_rating }}</li>
        </ul>
        <p>(Отзывов: {{ product.count_reviews }})</p>
      </div>
    </div>
  </template>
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
