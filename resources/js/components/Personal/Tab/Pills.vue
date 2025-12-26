<template>
  <div class="col-xl-3 col-lg-4">
    <div class="d-flex align-items-start">
      <div class="nav my-account-page__menu flex-column nav-pills me-3"
           id="v-pills-tab"
           role="tablist"
           aria-orientation="vertical"
      >
        <template v-for="tab in tabs">
          <button :class="`nav-link ${tab.is_active ? 'active' : ''}`"
                  :id="`v-pills-${tab.key}-tab`"
                  data-bs-toggle="pill"
                  :data-bs-target="`#v-pills-${tab.key}`"
                  type="button"
                  role="tab"
                  :aria-controls="`v-pills-${tab.key}`"
                  :aria-selected="`${tab.is_active ? 'true' : 'false'}`"
          >
            <span>{{ tab.title }}</span>
          </button>
        </template>
        <AuthLogoutComponent></AuthLogoutComponent>
      </div>
    </div>
  </div>
</template>

<script>
import AuthLogoutComponent from "@/components/Auth/Logout.vue";

export default {
  name: 'PersonalTabPillsComponent',
  components: {
    AuthLogoutComponent
  },
  props: [
    'tabs'
  ]
}
</script>

<style scoped>

</style>
