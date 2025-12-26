<template>
  <div class="col-lg-7">
    <div class="tab-content " id="v-pills-tabContent">
      <template v-for="tab in tabs">
        <div :class="`tab-pane fade ${tab.is_active ? 'show active' : ''}`"
             :id="`v-pills-${tab.key}`"
             role="tabpanel"
             :aria-labelledby="`v-pills-${tab.key}-tab`"
        >
          <div class="tabs-content__single">
            <component :is="tab.component"
                       :user="user"
            ></component>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
import OrderIndexComponent from "@/components/Order/Index.vue";
import UserEditComponent from "@/components/User/Edit.vue";
import UserShowComponent from "@/components/User/Show.vue";

export default {
  name: 'PersonalTabIndexComponent',
  components: {
    OrderIndexComponent,
    UserEditComponent,
    UserShowComponent
  },
  props: [
    'tabs',
    'user'
  ]
}
</script>

<style scoped>

</style>
