<template>
  <div class="review-single pt-0 hed">
    <div class="ratting">
      <i class="flaticon-star-1"></i> {{ product.average_rating }}
      <span class="ps-2">Основан на {{ product.count_reviews }} отзывах</span>
    </div>
  </div>
  <div class="review-single" v-for="review in product.reviews">
    <div class="left">
      <div class="ratting">
        <template v-for="ratingValue in ratingValues">
          <i class="flaticon-star-1" v-if="ratingValue <= review.rating"></i>
        </template>
      </div>
      <h6>{{ review.title }} <span>{{ review.user_name }}, {{ review.date_added }}</span></h6>
      <p>{{ review.review }}</p>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductReviewIndexComponent',
  data() {
    return {
      ratingValues: [1, 2, 3, 4, 5],
    }
  },
  props: [
    'product'
  ]
}
</script>

<style scoped>

</style>
