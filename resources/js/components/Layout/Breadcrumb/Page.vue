<template>
  <!--Start Breadcrumb Style2-->
  <template v-if="pageLoaded">
    <LayoutBreadcrumbShowComponent :title="title ?? page.title"
                                   :backgroundImage="page.background_image_url"
    >
      <ul>
        <template v-if="page.parent && page.parent.parent">
          <LayoutBreadcrumbParentComponent :routerLinkTo="page.parent.parent.code"
                                           :title="page.parent.parent.title"
                                           :isFirstLevel="true"
          ></LayoutBreadcrumbParentComponent>
        </template>
        <template v-if="page.parent">
          <LayoutBreadcrumbParentComponent :routerLinkTo="page.parent.code"
                                           :title="page.parent.title"
                                           :isFirstLevel="page.parent.parent === null"
          ></LayoutBreadcrumbParentComponent>
        </template>
        <LayoutBreadcrumbItemComponent :title="title ?? page.title"></LayoutBreadcrumbItemComponent>
      </ul>
    </LayoutBreadcrumbShowComponent>
  </template>
  <!--End Breadcrumb Style2-->
</template>

<script>
import LayoutBreadcrumbItemComponent from "@/components/Layout/Breadcrumb/Item.vue";
import LayoutBreadcrumbParentComponent from "@/components/Layout/Breadcrumb/Parent.vue";
import LayoutBreadcrumbShowComponent from "@/components/Layout/Breadcrumb/Show.vue";

export default {
  name: 'LayoutBreadcrumbPageComponent',
  components: {
    LayoutBreadcrumbItemComponent,
    LayoutBreadcrumbParentComponent,
    LayoutBreadcrumbShowComponent
  },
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
