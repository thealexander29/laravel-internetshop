<template>
  <PersonalIndexComponent :activeTab="'orders'"></PersonalIndexComponent>
</template>

<script>
import PersonalIndexComponent from "@/components/Personal/Index.vue";

export default {
  name: 'PersonalOrdersView',
  components: {
    PersonalIndexComponent
  }
}
</script>

<style scoped>

</style>
