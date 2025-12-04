<template>
  <template v-if="categoriesLoaded">
    <div class="col-lg-6 mt--30" v-if="categories">
      <div class="row justify-content-center">
        <div class="col-sm-6 mt-30 col-8 text-center" v-for="category in categories">
          <div class="categories-one__thumb wow fadeInLeft animated">
            <img :src="category.image_url" :alt="category.title">
            <div class="text">
              <h2>
                <router-link :to="{name: 'category.show', params: {code: category.code}}">
                  {{ category.title }}
                </router-link>
              </h2>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
</template>

<script>
export default {
  name: 'CategoryMainComponent',
  mounted() {
    this.getCategories();
  },
  data() {
    return {
      categoriesLoaded: false,
      categories: [],
    }
  },
  methods: {
    getCategories() {
      axios.get('/api/categories')
      .then(res => {
        console.log(res);
        this.categories = res.data.data ?? [];
        if (this.categoriesLoaded === false) {
          this.categoriesLoaded = true;
        }
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    }
  }
}
</script>

<style scoped>

</style>
