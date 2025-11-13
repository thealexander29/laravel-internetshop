<template>
  <div class="cart-check-out cart-contact mt-30">
    <h3>Контактные данные</h3>
    <ul class="cart-check-out-list">
      <template v-for="modelElement in modelElements">
        <li v-if="modelElement.condition !== false">
          <div class="left">
            <p>{{ modelElement.title }}:</p>
          </div>
          <div class="right">
            <input :type="modelElement.type"
                   v-model="contact[modelElement.value]"
                   @change.prevent="changeContact"
            >
            <ErrorIndexComponent :errors="errors[modelElement.errorValue]"></ErrorIndexComponent>
          </div>
        </li>
      </template>
      <li>
        <div class="left"></div>
        <div class="right"></div>
      </li>
    </ul>
  </div>
</template>

<script>
import ErrorIndexComponent from "@/components/Error/Index.vue";

export default {
  name: 'OrderContactComponent',
  components: {
    ErrorIndexComponent
  },
  props: [
    'contact',
    'needAddress',
    'errors'
  ],
  data() {
    return {
      modelElements: [
        {
          title: 'Имя',
          type: 'text',
          value: 'name',
          errorValue: 'contact_name',
        },
        {
          title: 'Фамилия',
          type: 'text',
          value: 'surname',
          errorValue: 'contact_surname',
        },
        {
          title: 'Отчество',
          type: 'text',
          value: 'patronymic',
          errorValue: 'contact_patronymic',
        },
        {
          title: 'Email',
          type: 'email',
          value: 'email',
          errorValue: 'contact_email',
        },
        {
          title: 'Адрес',
          type: 'text',
          value: 'address',
          errorValue: 'contact_address',
          condition: this.needAddress !== false,
        }
      ],
      contactModel: {
        name: this.contact.name,
        surname: this.contact.surname,
        patronymic: this.contact.patronymic,
        email: this.contact.email,
        address: this.contact.address,
      }
    }
  },
  methods: {
    changeContact() {
      this.$emit('set-contact', this.contactModel);
    },
  }
}
</script>

<style scoped>
input {
  padding: 5px;
}
.cart-contact .left {
  width: 20%;
}
.cart-contact .right {
  width: 80%;
}
</style>
