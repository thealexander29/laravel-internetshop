<template>
  <section class="product-categories-one pb-60" v-if="categories">
    <div class="container">
      <div class="row wow fadeInUp animated">
        <div class="col-xl-12">
          <div class="product-categories-one__inner">
            <ul>
              <li v-for="category in categories">
                <router-link :to="getRouterLinkTo(category)" class="img-box">
                  <div class="inner">
                    <img :src="category.image_url" :alt="category.title" />
                  </div>
                </router-link>
                <div class="title">
                  <router-link :to="getRouterLinkTo(category)">
                    <h6>{{ category.title }}</h6>
                  </router-link>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: 'CategoryIndexComponent',
  props: [
    'categories'
  ],
  data() {
    return {
      keyword: this.$route.query.keyword ?? null,
    }
  },
  methods: {
    getRouterLinkTo(category) {
      let routerLinkTo = {
        name: 'category.show',
        params: {code: category.code},
      };
      if (this.keyword) {
        routerLinkTo.query = {'keyword': this.keyword};
      }
      return routerLinkTo;
    }
  }
}
</script>

<style scoped>

</style>
