<template>
  <template v-if="user">
    <h4><span>Редактировать данные пользователя</span></h4>
    <form class="common-form">
      <div class="form-group">
        <input v-model="user.name" type="text" class="form-control" placeholder="Имя">
        <span v-if="errors.name" class="invalid-feedback" role="alert" style="display: block;">
          <strong v-for="error in errors.name">{{ error }}</strong>
        </span>
      </div>
      <div class="form-group">
        <input v-model="user.email" type="email" class="form-control" placeholder="Email">
        <span v-if="errors.email" class="invalid-feedback" role="alert" style="display: block;">
          <strong v-for="error in errors.email">{{ error }}</strong>
        </span>
      </div>
      <div class="form-group">
        <input v-model="password" type="password" id="password-field" class="form-control" placeholder="Новый пароль">
        <span v-if="errors.password" class="invalid-feedback" role="alert" style="display: block;">
          <strong v-for="error in errors.password">{{ error }}</strong>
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
        <span v-if="errors.old_password" class="invalid-feedback" role="alert" style="display: block;">
          <strong v-for="error in errors.old_password">{{ error }}</strong>
        </span>
      </div>
      <button @click.prevent="updateUser" type="submit" class="btn--primary style2">Редактировать</button>
    </form>
  </template>
</template>

<script>
  export default {
    'name': 'UserEditComponent',
    data() {
      return {
        password: null,
        password_confirmation: null,
        old_password: null,
        errors: {},
      }
    },
    props: [
      'user'
    ],
    methods: {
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
          this.$parent.user = res.data.data;
          this.password = null;
          this.password_confirmation = null;
          this.old_password = null;
          this.errors = {};
          alert('Данные пользователя успешно изменены');
        })
        .catch(err => {
          console.log(err.response);
          this.errors = err.response.data.errors;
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
