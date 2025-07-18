<template>
  <main class="overflow-hidden ">
    <!--Start Breadcrumb Style2-->
    <section class="breadcrumb-area" style="background-image: url(http://laravel-internetshop/assets/images/inner-pages/breadcum-bg.png);">
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="breadcrumb-content text-center wow fadeInUp animated">
              <h2>My Account </h2>
              <div class="breadcrumb-menu">
                <ul>
                  <li><a href="index.html"><i class="flaticon-home pe-2"></i>Home</a></li>
                  <li> <i class="flaticon-next"></i> </li>
                  <li class="active">My Account</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Breadcrumb Style2-->
    <!--Start My Account Page-->
    <section class="my-account-page pt-120 pb-120">
      <div class="container">
        <div class="row wow fadeInUp animated">
          <!--Start My Account Page Menu-->
          <div class="col-xl-3 col-lg-4">
            <div class="d-flex align-items-start">
              <div class="nav my-account-page__menu flex-column nav-pills me-3"
                   id="v-pills-tab"
                   role="tablist"
                   aria-orientation="vertical"
              >
                <button class="nav-link active"
                        id="v-pills-dashboard-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#v-pills-dashboard"
                        type="button"
                        role="tab"
                        aria-controls="v-pills-dashboard"
                        aria-selected="true"
                ><span>Информация</span></button>
                <button class="nav-link"
                        id="v-pills-orders-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#v-pills-orders"
                        type="button"
                        role="tab"
                        aria-controls="v-pills-orders"
                        aria-selected="false"
                ><span>Заказы</span></button>
                <button class="nav-link"
                        id="v-pills-account-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#v-pills-account"
                        type="button"
                        role="tab"
                        aria-controls="v-pills-account"
                        aria-selected="false"
                ><span>Профиль</span>
                </button>
                <LogoutComponent></LogoutComponent>
              </div>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="tab-content " id="v-pills-tabContent">
              <div class="tab-pane fade show active"
                   id="v-pills-dashboard"
                   role="tabpanel"
                   aria-labelledby="v-pills-dashboard-tab"
              >
                <div class="tabs-content__single">
                  <UserShowComponent :user="user"></UserShowComponent>
                </div>
              </div>
              <div class="tab-pane fade"
                   id="v-pills-orders"
                   role="tabpanel"
                   aria-labelledby="v-pills-orders-tab"
              >
                <div class="tabs-content__single">
                  <OrderIndexComponent :user="user"></OrderIndexComponent>
                </div>
              </div>
              <div class="tab-pane fade"
                   id="v-pills-account"
                   role="tabpanel"
                   aria-labelledby="v-pills-account-tab"
              >
                <div class="tabs-content__single">
                  <UserEditComponent :user="user"></UserEditComponent>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End My Account Page-->
  </main>
</template>

<script>
import UserShowComponent from "@/components/User/Show.vue";
import OrderIndexComponent from "@/components/Order/Index.vue";
import UserEditComponent from "@/components/User/Edit.vue";
import LogoutComponent from "@/components/Logout.vue";

export default {
  name: 'PersonalView',
  components: {UserShowComponent, OrderIndexComponent, UserEditComponent, LogoutComponent},
  data() {
    return {
      user: null,
    }
  },
  mounted() {
    this.getUser();
    $(document).trigger('changed');
  },
  methods: {
    getUser() {
      const token = localStorage.getItem('access_token');
      return axios.get('/api/personal', {
        headers: {"Authorization" : `Bearer ${token}`}
      })
      .then( res => {
        console.log(res);
        this.user = res.data.data;
      })
      .catch(err => {
        console.log(err.response);
      });
    }
  }
}
</script>

<style scoped>

</style>
