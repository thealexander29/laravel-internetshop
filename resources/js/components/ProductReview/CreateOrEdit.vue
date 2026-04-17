<template>
  <template v-if="params.user">
    <div class="review-from-box mt-30" v-if="successReview === false">
      <template v-if="productReviewId">
        <h6>Изменить отзыв</h6>
        <span>Измененный отзыв будет проходить одобрение заново.</span>
      </template>
      <template v-else>
        <h6>Написать отзыв</h6>
      </template>
      <form action="#" class="review-from">
        <input type="hidden" v-model="productId">
        <input type="hidden" v-model="rating">
        <div class="row">
          <div class="col-lg-12">
            <div class="ratting-box">
              <p>Рейтинг</p>
              <div class="ratting">
                <template v-for="ratingValue in params.ratingValues">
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
                     v-model="userName"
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
              <textarea v-model="reviewText"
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
  <template v-else>
    <div class="review-from-box mt-30">
      <h6>Написать отзыв</h6>
      <span>Если хотите написать отзыв, пожалуйста,
        <router-link :to="{name: 'auth.login'}" class="review-auth-link">авторизуйтесь</router-link>.
      </span>
    </div>
  </template>
</template>

<script>
export default {
  name: 'ProductReviewCreateOrEditComponent',
  mounted() {
    if (this.params.review) {
      this.setUserReview(this.params.review);
    }
  },
  data() {
    return {
      productReviewId: null,
      productId: this.params.product.id,
      rating: null,
      userName: this.params.user ? this.params.user.name : null,
      title: null,
      reviewText: null,
      successReview: false,
      errors: {},
    }
  },
  props: [
    'params'
  ],
  methods: {
    setRating(value) {
      this.rating = value;
    },
    setUserReview(review) {
      this.setRating(review.rating);
      this.userName = review.user_name;
      this.title = review.title;
      this.reviewText = review.review;
      this.productReviewId = review.id;
    },
    storeReview() {
      this.errors = {};
      axios.post('/api/product_reviews', {
        'product_review_id': this.productReviewId,
        'product_id': this.productId,
        'rating': this.rating,
        'user_name': this.userName,
        'title': this.title,
        'review': this.reviewText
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
  .review-auth-link {
    margin-top: 10px;
    color: var(--thm-base);
    text-decoration: underline;
    font-size: 14px;
  }
</style>
