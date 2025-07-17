<template>
  <template v-if="user">
    <h4><span>Редактировать данные пользователя</span></h4>
    <form class="common-form">
      <div class="form-group">
        <input v-model="user.name" type="text" class="form-control" placeholder="Имя">
        <span v-if="errors.name" class="invalid-feedback" role="alert" style="display: block;">
        <strong>{{ errors.name[0] }}</strong>
      </span>
      </div>
      <div class="form-group">
        <input v-model="user.email" type="email" class="form-control" placeholder="Email">
        <span v-if="errors.email" class="invalid-feedback" role="alert" style="display: block;">
        <strong>{{ errors.email[0] }}</strong>
      </span>
      </div>
      <div class="form-group">
        <input v-model="password" type="password" id="password-field" class="form-control" placeholder="Новый пароль">
        <span v-if="errors.password" class="invalid-feedback" role="alert" style="display: block;">
        <strong>{{ errors.password[0] }}</strong>
      </span>
      </div>
      <div class="form-group">
        <input v-model="password_confirmation"
               type="password"
               id="password-confirmation-field"
               class="form-control"
               placeholder="Подтверждение пароля"
        >
      </div>
      <div class="form-group">
        <input v-model="old_password"
               type="password"
               id="old-password-field"
               class="form-control"
               placeholder="Текущий пароль"
        >
      </div>
      <button @click.prevent="updateUser" type="submit" class="btn--primary style2">Редактировать</button>
    </form>
  </template>
</template>

<script>
  import UserShowComponent from "@/components/User/Show.vue";
  import router from "@/router";

  export default {
    'name': 'UserEditComponent',
    components: {UserShowComponent},
    data() {
      return {
        user: null,
        password: null,
        password_confirmation: null,
        old_password: null,
        errors: {},
      }
    },
    mounted() {
      this.getUser();
    },
    methods: {
      getUser() {
        UserShowComponent.methods.getUserFromApi().then(result => this.user = result);
      },
      updateUser() {
        const token = localStorage.getItem('access_token');
        axios.patch('/api/personal', {
          'name': this.user.name,
          'email': this.user.email,
          'password': this.password,
          'password_confirmation': this.password_confirmation,
          'old_password': this.old_password,
        }, {
          headers: {"Authorization" : `Bearer ${token}`}
        })
        .then( res => {
          console.log(res);
          this.getUser();
        })
        .catch(err => {
          console.log(err.response);
        })
        .finally(v => {
          $(document).trigger('changed');
        });
      }
    }
  }
</script>

<style scoped>

</style>
