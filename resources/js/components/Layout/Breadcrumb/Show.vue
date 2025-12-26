<template>
  <!--Start Breadcrumb Style2-->
  <div class="breadcrumb-area"
       :style="`background-image: url(${backgroundImage});`"
  >
    <div class="container">
      <div class="row">
        <div class="col-xl-12">
          <div class="breadcrumb-content pb-60 text-center wow fadeInUp animated">
            <h2>{{ title }}</h2>
            <div class="breadcrumb-menu">
              <slot />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--End Breadcrumb Style2-->
</template>

<script>
export default {
  name: 'LayoutBreadcrumbShowComponent',
  props: [
    'backgroundImage',
    'title'
  ]
}
</script>

<style scoped>

</style>
