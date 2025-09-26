<template>
  <div class="review-from-box mt-30" v-if="successReview === false">
    <h6>Написать отзыв</h6>
    <form action="#" class="review-from">
      <input type="hidden" v-model="product_id">
      <input type="hidden" v-model="rating">
      <div class="row">
        <div class="col-lg-12">
          <div class="ratting-box">
            <p>Рейтинг</p>
            <div class="ratting">
              <template v-for="ratingValue in ratingValues">
                <i :class="`flaticon-star-1 ${ratingValue <= this.rating ? 'selected' : ''}`"
                   @click.prevent="setRating(ratingValue)"
                ></i>
              </template>
            </div>
            <span v-if="errors.rating"
                  class="invalid-feedback"
                  role="alert"
                  style="display: block;"
            >
              <strong v-for="error in errors.rating">{{ error }}</strong>
            </span>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="form-group">
            <label for="review_user_name">Ваше имя</label>
            <input type="text"
                   v-model="user_name"
                   id="review_user_name"
                   class="form-control"
                   placeholder="Ваше имя"
            >
            <span v-if="errors.user_name"
                  class="invalid-feedback"
                  role="alert"
                  style="display: block;"
            >
              <strong v-for="error in errors.user_name">{{ error }}</strong>
            </span>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="form-group">
            <label for="review_title">Заголовок</label>
            <input type="text"
                   v-model="title"
                   id="review_title"
                   class="form-control"
                   placeholder="Заголовок отзыва"
            >
            <span v-if="errors.title"
                  class="invalid-feedback"
                  role="alert"
                  style="display: block;"
            >
              <strong v-for="error in errors.title">{{ error }}</strong>
            </span>
          </div>
        </div>
        <div class="col-12">
          <div class="form-group m-0">
            <label for="review_text">Текст отзыва</label>
            <textarea v-model="review"
                      id="review_text"
                      placeholder="Напишите отзыв"
            ></textarea>
            <span v-if="errors.review"
                  class="invalid-feedback"
                  role="alert"
                  style="display: block;"
            >
              <strong v-for="error in errors.review">{{ error }}</strong>
            </span>
          </div>
        </div>
      </div>
      <button type="submit" class="btn--primary style2 " @click.prevent="storeReview()">Отправить</button>
    </form>
  </div>
  <div class="review-from-box mt-30" v-else>
    <h6>Благодарим за отзыв!</h6>
    <span>Отзыв будет опубликован после одобрения.</span>
  </div>
</template>

<script>
export default {
  name: 'ProductReviewIndexComponent',
  data() {
    return {
      ratingValues: [1, 2, 3, 4, 5],
      product_id: this.product.id,
      rating: null,
      user_name: null,
      title: null,
      review: null,
      successReview: false,
      errors: {},
    }
  },
  props: [
    'product'
  ],
  methods: {
    setRating(value) {
      this.rating = value;
    },
    storeReview() {
      this.errors = {};
      axios.post('/api/product_reviews', {
        'product_id': this.product_id,
        'rating': this.rating,
        'user_name': this.user_name,
        'title': this.title,
        'review': this.review
      })
      .then( res => {
        console.log(res);
        this.successReview = true;
      })
      .catch(err => {
        console.log(err.response);
        this.errors = err.response.data.errors;
      })
      .finally(v => {
        $(document).trigger('changed');
      });
    }
  }
}
</script>

<style scoped>
  .review-from .ratting i.selected {
    color: var(--thm-base);
  }
</style>
