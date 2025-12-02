<template>
  <template v-if="type === 'index'">
    <div class="product-view-style d-flex justify-content-md-between justify-content-center">
      <ul class="nav nav-pills" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation" v-for="tab in tabs">
          <button :class="`nav-link ${tab.is_active ? 'active' : ''}`"
                  :id="`pills-${tab.key}-tab`"
                  data-bs-toggle="pill"
                  :data-bs-target="`#pills-${tab.key}`"
                  type="button"
                  role="tab"
                  :aria-selected="`${tab.is_active ? 'true' : 'false'}`"
          >
            <i :class="`flaticon-${tab.key}`"></i>
          </button>
        </li>
      </ul>
      <button class="slidebarfilter d-lg-none d-flex">
        <i class="flaticon-edit"></i>
      </button>
    </div>
  </template>
  <template v-else-if="type === 'main'">
    <div class="row">
      <div class="col-12">
        <ul class="nav nav-pills justify-content-center" id="pills-tab-two" role="tablist">
          <li class="nav-item" role="presentation" v-for="tab in tabs">
            <button :class="`nav-link ${tab.is_active ? 'active' : ''}`"
                    :id="`pills-${tab.key}-tab`"
                    data-bs-toggle="pill"
                    :data-bs-target="`#pills-${tab.key}`"
                    type="button"
                    role="tab"
                    :aria-controls="`pills-${tab.key}`"
                    :aria-selected="`${tab.is_active ? 'true' : 'false'}`"
            >{{ tab.title }}</button>
          </li>
        </ul>
      </div>
    </div>
  </template>
</template>

<script>
export default {
  name: 'ProductTabPillsComponent',
  props: [
    'tabs',
    'type'
  ]
}
</script>

<style scoped>

</style>
