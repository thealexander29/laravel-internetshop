<template>
  <PersonalIndexComponent :activeTab="'dashboard'"></PersonalIndexComponent>
</template>

<script>
import PersonalIndexComponent from "@/components/Personal/Index.vue";

export default {
  name: 'PersonalView',
  components: {
    PersonalIndexComponent
  }
}
</script>

<style scoped>

</style>
