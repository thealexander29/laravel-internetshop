<template>
  <h4>
    <span>Редактировать данные пользователя</span>
  </h4>
  <form class="common-form mb-4">
    <div class="form-group">
      <input v-model="name" type="text" class="form-control" placeholder="Имя">
      <span v-if="errors.name" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.name">{{ error }}</strong>
      </span>
    </div>
    <div class="form-group">
      <input v-model="surname" type="text" class="form-control" placeholder="Фамилия">
      <span v-if="errors.surname" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.surname">{{ error }}</strong>
      </span>
    </div>
    <div class="form-group">
      <input v-model="patronymic" type="text" class="form-control" placeholder="Отчество">
      <span v-if="errors.patronymic" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.patronymic">{{ error }}</strong>
      </span>
    </div>
    <div class="form-group">
      <input v-model="email" type="email" class="form-control" placeholder="Email">
      <span v-if="errors.email" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.email">{{ error }}</strong>
      </span>
    </div>
    <div class="form-group">
      <input v-model="age" type="number" class="form-control" placeholder="Возраст">
      <span v-if="errors.age" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.age">{{ error }}</strong>
      </span>
    </div>
    <div class="form-group gender-select" v-if="genders">
      <select v-model="gender" class="form-control">
        <option disabled>Пол</option>
        <option v-for="genderItem in genders" :value="genderItem.id">{{ genderItem.title }}</option>
      </select>
      <span v-if="errors.gender" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.gender">{{ error }}</strong>
      </span>
    </div>
    <div class="form-group">
      <input v-model="address" type="text" class="form-control" placeholder="Адрес">
      <span v-if="errors.address" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.address">{{ error }}</strong>
      </span>
    </div>
    <div class="mb-3" v-if="success.user">
      <span class="text-success">{{ success.user }}</span>
    </div>
    <button @click.prevent="updateUser" type="submit" class="btn--primary style2">Редактировать</button>
  </form>
  <h4>
    <span>Изменить пароль</span>
  </h4>
  <form class="common-form">
    <div class="form-group">
      <input v-model="password"
             type="password"
             id="password-field"
             class="form-control"
             placeholder="Новый пароль"
      >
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
    <div class="mb-3" v-if="success.user_password">
      <span class="text-success">{{ success.user_password }}</span>
    </div>
    <button @click.prevent="updateUserPassword" type="submit" class="btn--primary style2">Изменить пароль</button>
  </form>
</template>

<script>
  export default {
    'name': 'UserEditComponent',
    data() {
      return {
        name: null,
        surname: null,
        patronymic: null,
        email: null,
        age: null,
        gender: null,
        genders: null,
        address: null,
        password: null,
        password_confirmation: null,
        old_password: null,
        errors: {},
        success: {},
      }
    },
    mounted() {
      this.getUser();
    },
    methods: {
      getUser() {
        return axios.get('/api/personal/edit')
        .then( res => {
          console.log(res);
          const user = res.data.data;
          this.name = user.name;
          this.surname = user.surname;
          this.patronymic = user.patronymic;
          this.email = user.email;
          this.age = user.age;
          this.gender = user.gender;
          this.address = user.address;
          this.genders = user.genders;
        })
        .finally(v => {
          $(document).trigger('changed');
        });
      },
      setGender() {
        const gender = $('.gender-select .option.selected').attr('data-value');
        if (gender) {
          this.gender = gender;
        }
      },
      updateUser() {
        this.success = {};
        this.setGender();
        axios.patch('/api/personal', {
          'name': this.name,
          'surname': this.surname,
          'patronymic': this.patronymic,
          'email': this.email,
          'age': this.age,
          'gender': this.gender,
          'address': this.address,
        })
        .then( res => {
          console.log(res);
          this.errors = {};
          this.success.user = 'Данные пользователя успешно изменены';
        })
        .catch(err => {
          console.log(err.response);
          this.errors = err.response.data.errors;
        })
        .finally(v => {
          $(document).trigger('changed');
        });
      },
      updateUserPassword() {
        this.success = {};
        axios.patch('/api/personal/password', {
          'password': this.password,
          'password_confirmation': this.password_confirmation,
          'old_password': this.old_password,
        })
        .then( res => {
          console.log(res);
          this.password = null;
          this.password_confirmation = null;
          this.old_password = null;
          this.errors = {};
          this.success.user_password = 'Пароль успешно изменен';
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

<style>
.nice-select.form-control {
  height: 60px;
  width: 100%;
  background-color: #f3f3f3;
  color: var(--thm-gray);
  font-size: 14px;
  font-weight: 300;
  padding: 0 30px;
  margin-bottom: 30px;
}
.nice-select.form-control span {
  margin: 10px 0;
}
</style>
