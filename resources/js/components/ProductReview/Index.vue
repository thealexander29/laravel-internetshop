<template>
  <template v-if="params.product.count_reviews > 0">
    <div class="review-single pt-0 hed">
      <div class="ratting">
        <i class="flaticon-star-1"></i> {{ params.product.average_rating }}
        <span class="ps-2">Основан на {{ params.product.count_reviews }} отзывах</span>
      </div>
    </div>
    <div class="review-single" v-for="productReview in params.product.reviews">
      <div class="left">
        <div class="ratting">
          <template v-for="ratingValue in params.ratingValues">
            <i class="flaticon-star-1" v-if="ratingValue <= productReview.rating"></i>
          </template>
        </div>
        <h6>
          {{ productReview.title }}
          <span>{{ productReview.user_name }}, {{ productReview.date_added }}</span>
        </h6>
        <template v-if="params.review && params.review.id === productReview.id"> (Ваш отзыв)</template>
        <p>{{ productReview.review }}</p>
      </div>
    </div>
  </template>
  <template v-else>
    <div class="review-from-box mt-30">
      <span>Отзывов пока нет.</span>
    </div>
  </template>
</template>

<script>
export default {
  name: 'ProductReviewIndexComponent',
  props: [
    'params'
  ]
}
</script>

<style scoped>

</style>
