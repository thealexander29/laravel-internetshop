<template>
  <div>
    <template v-for="banner in banners">
      <div class="container pt-120 pb-120 ">
        <div class="row justify-content-lg-between justify-content-center align-items-center">
          <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-10 mt--30">
            <div class="categories-one__content mt-30 ">
              <div class="section-title categories-one__sec-title text-lg-start text-center">
                <div class="tagline wow fadeInUp">
                  <h5>Магазинчик</h5>
                </div>
                <h2 class="title wow fadeInUp">{{ banner.title }}</h2>
                <p>{{ banner.content }}</p>
                <div class="button-box wow fadeInUp">
                  <template v-if="banner.button_text">
                    <BannerUrlComponent :banner="banner" :className="'btn--primary style2'">
                      {{ banner.button_text }}
                    </BannerUrlComponent>
                  </template>
                </div>
              </div>
            </div>
          </div>
          <CategoryMainComponent></CategoryMainComponent>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import BannerUrlComponent from "@/components/Banner/Url.vue";
import CategoryMainComponent from "@/components/Category/Main.vue";

export default {
  name: 'BannerIndexAuthorComponent',
  components: {
    BannerUrlComponent,
    CategoryMainComponent
  },
  props: [
    'banners',
  ]
}
</script>

<style scoped>

</style>
