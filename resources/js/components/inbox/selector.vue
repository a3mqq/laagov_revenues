<template>
  <div>
    <div class="col-12" v-if="isLoading">
      <div class="d-flex justify-content-center">
        <div class="spinner-border spinner-border-sm" role="status">
          <span class="sr-only">Loading...</span>
        </div>
      </div>
    </div>
    <div class="" v-else>
      <div class="form-group">
         <label for="airport" class="text-primary">المطار</label>
        <select class="form-control  text-right" v-model="airport" @change="getUsers" id="airport" required
          name="airport">
          <option v-for="selectedAirport in airports" :key="selectedAirport.id" :value="selectedAirport.id">
            {{selectedAirport.name}}</option>
        </select>
      </div>
      <div class="form-group" v-if="users.length">
        <label for="user" class="text-primary">المستخدم</label>
        <select class="form-control  text-right" v-model="user" id="user" required name="user">
          <option v-for="user in users" :key="user.id" :value="user.id">{{user.name}}</option>
        </select>
      </div>
    </div>
  </div>
</template>

<script>
  export default {
    data() {
      return {
        airports: [],
        airport: null,
        users: [],
        user: null,
        isLoading: true,
      };
    },
    methods: {
      getAirports() {
        let _this = this;
        _this.isLoading = true;
        this.$instance
          .get("/airports")
          .then((res) => {
            _this.airports = res.data.data;
          })
          .then(() => {
            _this.isLoading = false;
          });

        
      },
      getUsers() {
        if (this.airport) {
          let _this = this;
          _this.isLoading = true;
          this.$instance
            .get(`/airports/${_this.airport}/users`)
            .then((res) => {
              _this.users = res.data.data;
            })
            .then(() => {
              _this.isLoading = false;
            });
        }
      },
    },
    mounted() {
      this.getAirports();
    },
  };
</script>

<style>
</style>