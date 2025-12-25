<template>
  <template v-if="productReviewsLoaded">
    <section class="review-one pt-60 pb-60">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="review-one__section-head text-center wow fadeInUp animated">
              <div class="title">
                <h2>Последние отзывы покупателей</h2>
              </div>
              <p>Более {{ pagination.total ?? 0 }} отзывов</p>
            </div>
          </div>
          <div class="col-12 wow fadeInUp animated">
            <div class="reviewOneSlider owl-carousel">
              <div class="review-one__single-review" v-for="productReview in productReviews">
                <div class="review-one__single-content" v-if="productReview.product">
                  <div class="review-one__aurthor">
                    <div class="thumb">
                      <ProductUrlComponent :product="productReview.product">
                        <img :src="productReview.product.image_url"
                             :alt="productReview.product.title"
                        >
                      </ProductUrlComponent>
                    </div>
                    <span class="quate">
                      <i class="flaticon-right-quotes-symbol"></i>
                    </span>
                  </div>
                  <div class="review-one__review-text">
                    <p>
                      <span class="ratting">
                        <i class="flaticon-star-1"></i> {{ productReview.rating }}
                      </span>
                      <span>
                        <strong>{{ productReview.title }}</strong>
                      </span>
                      <span>{{ productReview.review }}</span>
                    </p>
                    <h4>{{ productReview.user_name }}</h4>
                    <ProductUrlComponent :product="productReview.product">
                      <span>Отзыв на продукт «{{ productReview.product.title }}»</span>
                    </ProductUrlComponent>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </template>
</template>

<script>
import ProductUrlComponent from "@/components/Product/Url.vue";

export default {
  name: 'ProductReviewMainComponent',
  components: {
    ProductUrlComponent
  },
  mounted() {
    this.getProductReviews();
  },
  data() {
    return {
      productReviewsLoaded: false,
      productReviews: [],
      pagination: null,
    }
  },
  methods: {
    getProductReviews() {
      axios.get('/api/product_reviews')
      .then(res => {
        console.log(res);
        this.productReviews = res.data.data ?? [];
        this.pagination = res.data.meta ?? [];
        if (this.productReviewsLoaded === false) {
          this.productReviewsLoaded = true;
        }
      })
      .finally(v => {
        $(document).trigger('changedReviewSlider');
      })
    }
  }
}
</script>

<style scoped>
.review-one__review-text a {
  color: var(--thm-gray);
}
</style>
