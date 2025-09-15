<template>
  <div class="parent-container">
    <div class="alert alert-success" v-show="success">تمت تحديث الفاتورة بنجاح</div>
    <div class="container">
      <div class="page-loading" v-if="isLoading">
        <div class="card text-center p-3">
          <p class="text-center m-0">يرجى الانتظار</p>
        </div>
      </div>
      <div class="page-loaded" v-else>
        <div class="card text-center">
          <div class="card-header text-light font-weight-bold bg-primary">
            بيانات الفاتورة
          </div>
          <div class="card-body p-3">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">التاريخ</label>
                  <input type="month" v-model="date" class="form-control" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">شركة الطيران</label>
                  <select v-model="flightCompany" class="form-control">
                    <option value="">حدد شركة الطيران</option>
                    <option
                      v-for="item in flightCompanies"
                      :value="item.id"
                      :key="item.id"
                    >
                      {{ item.name }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header bg-primary text-light">إحتساب القيمة</div>
          <div class="card-body p-3">
            <button class="btn btn-success mb-3 btn-sm" @click="insertItem()">
              إضافة حقل <i class="fa fa-plus"></i>
            </button>
            <table class="table table-bordered border-dark">
              <thead class="bg-secondary">
                <th>#</th>
                <th>النوع</th>
                <th>العدد</th>
                <th>الفرد</th>
                <th>إجمالي الفرد</th>
                <th>الامن</th>
                <th>اجمالي الامن</th>
                <th>الإجمالي</th>
                <th>الاعدادات</th>
              </thead>
              <tbody>
                <tr v-for="(item, index) in items" :key="item.id">
                  <td>{{ ++index }}</td>
                  <td class="p-2">
                    <select
                      class="form-control"
                      v-model="item.cost"
                      @change="changeCost(item)"
                    >
                      <option value="">حدد نوع</option>
                      <option v-for="cost in costs" :value="cost.id">
                        {{ cost.name }}
                      </option>
                    </select>
                  </td>
                  <td class="p-2">
                    <input
                      type="number"
                      @input="changeQty(item)"
                      v-model="item.qty"
                      class="form-control form-control-sm"
                      placeholder="إكتب العدد"
                    />
                  </td>
                  <td>{{ item.person }}</td>
                  <td>{{ item.total_person }}</td>
                  <td>{{ item.security }}</td>
                  <td>{{ item.total_security }}</td>
                  <td>{{ item.total }}</td>
                  <td>
                    <button
                      v-show="index != 1"
                      @click="deleteItem(item)"
                      class="btn btn-danger"
                    >
                      <i class="fa fa-minus"></i>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <button class="btn btn-primary" @click="updatedDeparture()">حفظ</button>
        <div class="">
          <span class="small text-danger" v-show="errorForm"
            >يرجى التأكد من كل المعلومات</span
          >
          <span class="small text-success" v-show="Loading">يرجى الانتظار</span>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
export default {
  props: ["uid"],
  data() {
    return {
      isLoading: true,
      flightCompanies: [],
      date: null,
      flightCompany: null,
      costs: [],
      items: [],
      errorForm: false,
      Loading: false,
      success: false,
      bill: null,
    };
  },

  methods: {
    getCompanies() {
      let _this = this;
      this.isLoading = true;
      this.$instance
        .get("/companies")
        .then((res) => {
          _this.flightCompanies = res.data.data;
          console.log(this.flightCompanies);
        })
        .then(() => {
          _this.isLoading = false;
        });
    },

    getCosts() {
      let _this = this;
      this.isLoading = true;
      this.$instance
        .get("/departure/costs")
        .then((res) => {
          _this.costs = res.data.data;
        })
        .then(() => {
          _this.isLoading = false;
        });
    },

    getElements() {
      let _this = this;
      this.isLoading = true;
      this.$instance
        .get("/departure/get-elements/" + _this.uid)
        .then((res) => {
          _this.bill = res.data.data;
          _this.date = _this.bill.date;
          _this.flightCompany = _this.bill.flight_company_id;
          _this.bill.elements.forEach((element) => {
            _this.items.push({
              id: element.id,
              cost: element.cost_id,
              qty: element.qty,
              person: element.person,
              total_person: element.total_person,
              security: element.security,
              total_security: element.total_security,
              total: element.total,
            });
          });
        })
        .then(() => {
          _this.isLoading = false;
        });
    },

    insertItem() {
      this.items.push({
        id: Math.random(6),
        cost: "",
        qty: "",
        person: "",
        total_person: "",
        security: "",
        total_security: "",
        total: "",
      });
    },
    changeCost(item) {
      let cost = this.costs.find((c) => c.id == item.cost);
      if (cost) {
        item.person = cost.person;
        item.security = cost.security;
      } else {
        item.person = "";
        item.security = "";
      }
    },

    changeQty(item) {
      let cost = this.costs.find((c) => c.id == item.cost);
      if (item.qty && item.cost) {
        item.total_person = item.qty * cost.person;
        item.total_security = item.qty * cost.security;
        item.total = item.total_person + item.total_security;
      } else {
        item.total_person = "";
        item.total_security = "";
        item.total = "";
      }
    },

    deleteItem(item) {
      let filter = this.items.filter((i) => i.id != item.id);
      this.items = filter;
    },

    updatedDeparture() {
      this.errorForm = false;
      this.items.forEach((item) => {
        if (!item.qty || !item.cost) {
          this.errorForm = true;
        }
      });
      if (!this.date || !this.flightCompany) {
        this.errorForm = true;
      }

      if (!this.errorForm) {
        // send to store
        let data = {
          items: this.items,
          date: this.date,
          flight_company: this.flightCompany,
          bill: this.bill.id,
        };
        let _this = this;
        _this.$instance.post("/departure/update", data).then((res) => {
          _this.isLoading = false;
          if (res.data.status_code == 200) {
            this.success = true;
            setTimeout(() => {
              window.location.href = "/departure-bills?status_id=1";
            }, 400);
          }
        });
      }
    },
  },

  mounted() {
    this.getCompanies();
    this.getCosts();
    this.getElements();
  },
};
</script>
