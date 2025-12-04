<template>
  <ProductReviewIndexComponent v-if="loaded" :params="params"></ProductReviewIndexComponent>
  <ProductReviewCreateOrEditComponent v-if="loaded" :params="params"></ProductReviewCreateOrEditComponent>
</template>

<script>
import App from "@/App.vue";
import ProductReviewCreateOrEditComponent from "@/components/ProductReview/CreateOrEdit.vue";
import ProductReviewIndexComponent from "@/components/ProductReview/Index.vue";

export default {
  name: 'ProductReviewsComponent',
  components: {
    ProductReviewCreateOrEditComponent,
    ProductReviewIndexComponent
  },
  mounted() {
    this.isAuth = App.methods.hasToken();
    if (this.isAuth) {
      this.getUser();
    } else {
      this.loaded = true;
    }
  },
  data() {
    return {
      isAuth: null,
      user: null,
      loaded: false,
      review: null,
      params: {
        'product': this.product,
        'user': null,
        'review': null,
        'ratingValues': [1, 2, 3, 4, 5],
      },
    }
  },
  props: [
    'product'
  ],
  methods: {
    getUserReview() {
      axios.get(`/api/products/${this.product.id}/review`)
      .then( res => {
        console.log(res);
        if (res.data.data) {
          this.params.review = res.data.data;
        }
      })
      .catch(err => {
        console.log(err.response);
      })
      .finally(v => {
        this.loaded = true;
      });
    },
    getUser() {
      return axios.get('/api/personal')
      .then( res => {
        console.log(res);
        this.params.user = res.data.data;
        this.getUserReview();
      })
      .catch(err => {
        this.loaded = true;
      });
    }
  }
}
</script>

<style scoped>

</style>
