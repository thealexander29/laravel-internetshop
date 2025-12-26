<template>
  <main class="overflow-hidden ">
    <LayoutBreadcrumbPageComponent></LayoutBreadcrumbPageComponent>
    <template v-if="userLoaded">
      <!--Start My Account Page-->
      <section class="my-account-page pt-120 pb-120">
        <div class="container">
          <div class="row wow fadeInUp animated">
            <!--Start My Account Page Menu-->
            <template v-if="tabs">
              <PersonalTabPillsComponent :tabs="tabs"></PersonalTabPillsComponent>
              <PersonalTabIndexComponent :tabs="tabs" :user="user"></PersonalTabIndexComponent>
            </template>
          </div>
        </div>
      </section>
    </template>
    <!--End My Account Page-->
  </main>
</template>

<script>
import LayoutBreadcrumbPageComponent from "@/components/Layout/Breadcrumb/Page.vue";
import PersonalTabIndexComponent from "@/components/Personal/Tab/Index.vue";
import PersonalTabPillsComponent from "@/components/Personal/Tab/Pills.vue";

export default {
  name: 'PersonalIndexComponent',
  components: {
    LayoutBreadcrumbPageComponent,
    PersonalTabIndexComponent,
    PersonalTabPillsComponent
  },
  props: [
    'activeTab'
  ],
  data() {
    return {
      userLoaded: false,
      user: null,
      tabs: null,
    }
  },
  mounted() {
    this.getUser();
  },
  methods: {
    getUser() {
      axios.get('/api/personal')
      .then( res => {
        console.log(res);
        this.user = res.data.data;
        this.fillTabs();
        this.userLoaded = true;
      })
      .finally(v => {
        $(document).trigger('changed');
      });
    },
    fillTabs() {
      this.tabs = [
        {
          'title': 'Информация',
          'key': 'dashboard',
          'is_active': this.activeTab === null || this.activeTab === 'dashboard',
          'component': 'UserShowComponent'
        },
        {
          'title': 'Заказы',
          'key': 'orders',
          'is_active': this.activeTab === 'orders',
          'component': 'OrderIndexComponent'
        },
        {
          'title': 'Профиль',
          'key': 'edit',
          'is_active': this.activeTab === 'edit',
          'component': 'UserEditComponent'
        },
      ];
    }
  }
}
</script>

<style scoped>

</style>
