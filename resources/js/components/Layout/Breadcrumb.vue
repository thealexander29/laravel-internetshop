<template>
  <!--Start Breadcrumb Style2-->
  <template v-if="pageLoaded">
    <div class="breadcrumb-area"
         :style="`background-image: url(${page.background_image_url});`"
    >
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="breadcrumb-content pb-60 text-center wow fadeInUp animated">
              <h2>{{ title ?? page.title }}</h2>
              <div class="breadcrumb-menu">
                <ul>
                  <template v-if="page.parent">
                    <li>
                      <router-link :to="{name: page.parent.code}">
                        <i class="flaticon-home pe-2"></i>
                        {{ page.parent.title }}
                      </router-link>
                    </li>
                    <li>
                      <i class="flaticon-next"></i>
                    </li>
                  </template>
                  <li class="active">{{ title ?? page.title }}</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
  <!--End Breadcrumb Style2-->
</template>

<script>
export default {
  name: 'LayoutBreadcrumbComponent',
  props: [
    'title'
  ],
  mounted() {
    this.getPageData();
  },
  data() {
    return {
      pageLoaded: false,
      page: null,
    }
  },
  methods: {
    getPageData() {
      axios.get(`/api/pages/${this.$route.name}`)
      .then(res => {
        console.log(res);
        this.page = res.data.data ?? null;
        if (this.pageLoaded === false) {
          this.pageLoaded = true;
        }
      })
    }
  }
}
</script>

<style scoped>

</style>
