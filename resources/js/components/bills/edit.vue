<template>
  <div class="row">
    <div class="col-12">
      <block-ui v-if="isLoading" :loading="isLoading"></block-ui>
    </div>
    <div class="col-12">
      <form @submit.prevent="onSubmit">
        <div class="card m-b-30">
          <h6 class="card-header text-primary">بيانات قائمة الحساب</h6>
          <div class="card-body">
            <div class="row justify-content-bentween">
              <div class="col-lg-4">
                <custom-input
                  name_ar="تاريخ قائمة الحساب"
                  v-model="createDate"
                  :value="createDate"
                  type="date"
                  name="create_date"
                  required
                />
              </div>
              <div class="col-lg-4">
                <custom-input
                  name_ar="رقم الفاتورة"
                  :value="BillId"
                  disabled="disabled"
                />
              </div>
            </div>
          </div>
        </div>
        <div class="card m-b-30">
          <h6 class="card-header text-primary">بيانات الرحلة</h6>
          <div class="card-body">
            <div class="row">
              <div class="col-lg-4">
                <div class="form-group" v-if="flightCompanies.length > 0">
                  <label for="flight_company_id" class="form-label text-primary">
                    {{
                      page == "bill"
                        ? "علامة النداء لشركة الطيران"
                        : "علامة النداء للشركة الخدمية"
                    }}
                  </label>
                  <v-select
                    name="flight_company_id"
                    @input="getAirplanes"
                    v-model="flightCompany"
                    required
                    dir="rtl"
                    label="code"
                    :options="flightCompanies"
                  >
                    <template slot="option" slot-scope="option">
                      {{ option.code }}
                    </template>
                  </v-select>
                </div>
              </div>
              <div class="col-lg-4">
                <custom-input
                  name_ar="اسم الشركة "
                  readonly="readonly"
                  type="text"
                  name="flight_company_name"
                  :value="flightCompany ? flightCompany.name : ''"
                  required
                />
              </div>
            </div>
            <div class="row">
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="airplane_id" class="form-label text-primary"
                    >علامة التسجيل
                  </label>
                  <v-select
                    name="airplane_id"
                    v-model="airplane"
                    required
                    dir="rtl"
                    label="registration_id"
                    :options="airplanes"
                    @input="setTotal()"
                  >
                    <template slot="option" slot-scope="option">
                      {{ option.registration_id }}
                    </template>
                  </v-select>
                  <div class="form-check" dir="rtl">
                    <input
                      class="form-check-input"
                      :disabled="!flightCompany"
                      type="checkbox"
                      v-model="rented"
                      @change="isRented"
                      id="flexCheckDefault"
                    />
                    <label
                      class="form-check-label"
                      for="flexCheckDefault"
                      style="margin-right: 20px"
                    >
                      هل الطائرة مؤجره ؟
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <custom-input
                  name_ar="وزن الطائرة"
                  readonly="readonly"
                  type="text"
                  name="airplane_weight"
                  :value="airplane ? airplane.airplane_model.weight : ''"
                  required
                />
              </div>
              <div class="col-lg-4">
                <custom-input
                  name_ar="طراز الطائرة"
                  readonly="readonly"
                  type="text"
                  name="airplane_model"
                  :value="airplane ? airplane.airplane_model.name : ''"
                  required
                />
              </div>
              <div class="col-lg-4">
                <custom-input
                  name_ar="رقم الإيداع"
                  name="deposit_number"
                  type="number"
                  v-model="depositNumber"
                />
              </div>
              <div class="col-lg-4">
                <custom-input
                  name_ar="تاريخ وساعة الهبوط"
                  @input="CalculateHours"
                  type="date"
                  v-model="departureTime"
                  name="departure_time"
                  required
                >
                  <template #after>
                    <input
                      type="number"
                      class="form-control"
                      @input="CalculateHours"
                      v-model="departureMinute"
                      min="00"
                      max="59"
                      placeholder="59"
                    />
                    <input
                      type="number"
                      class="form-control"
                      @input="CalculateHours"
                      v-model="departureHour"
                      min="00"
                      max="23"
                      placeholder="23"
                    />:
                  </template>
                </custom-input>
                <p class="small text-danger" v-if="errorTime">
                  هناك خطأ في إدخال التاريخ
                </p>
              </div>
              <div class="col-lg-4">
                <custom-input
                  name_ar="تاريخ وساعة الإقلاع"
                  @input="CalculateHours"
                  type="date"
                  v-model="arrivalTime"
                  name="arrival_time"
                  required
                >
                  <template #after>
                    <input
                      type="number"
                      class="form-control"
                      @input="CalculateHours"
                      v-model="arrivalMinute"
                      min="0"
                      max="59"
                      placeholder="59"
                    />
                    <input
                      type="number"
                      class="form-control"
                      @input="CalculateHours"
                      v-model="arrivalHour"
                      min="0"
                      max="23"
                      placeholder="23"
                    />:
                  </template>
                </custom-input>
              </div>

              <div class="col-lg-4">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label class="text-primary"> إجمالي الدقائق</label>
                      <div class="row">
                        <div class="col-12">
                          <input
                            readonly="readonly"
                            placeholder="أدخل الدقائق هنا"
                            type="number"
                            name="total_minutes"
                            v-model="totalMinutes"
                            min="0"
                            class="form-control"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label class="text-primary"> إجمالي الساعات</label>
                      <div class="row">
                        <div class="col-12">
                          <input
                            readonly="readonly"
                            placeholder="أدخل الساعات هنا"
                            type="number"
                            name="total_hours"
                            v-model="totalHours"
                            min="0"
                            class="form-control"
                            step="1"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- <div class="col-lg-2">
                <div class="form-group">
                  <div class="col-12">
                    <div class="checkbox checkbox-primary">
                      <div class="custom-control custom-checkbox">
                        <input
                          type="checkbox"
                          class="custom-control-input"
                          id="stamp"
                          name="enable_stamp_fee"
                          disabled
                          v-model="enablestamp"
                        />
                        <label class="custom-control-label" for="stamp"> الدمغة</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div> -->
            </div>
          </div>
        </div>
        <div class="card m-b-30">
          <h6 class="card-header text-primary">إحتساب القيمة</h6>
          <div class="card-body">
            <div class="row">
              <div class="col-lg-3">
                <custom-input
                  name_ar="رسوم الهبوط"
                  @input="setTotal()"
                  :disabled="!enableLandingFee"
                  type="number"
                  step="0.01"
                  name="landing_fee"
                  v-model="landingFee"
                  readonly="readonly"
                  required
                >
                  <div class="input-group-text">
                    <input
                      type="checkbox"
                      disabled
                      name="enable_landing_fee"
                      id=""
                      v-model="enableLandingFee"
                      readonly="readonly"
                      @input="setValue('landingFee', setLandingFee())"
                    />
                  </div>
                </custom-input>
              </div>
              <div class="col-lg-3">
                <custom-input
                  name_ar="خدمات ملاحية"
                  @input="setTotal()"
                  :disabled="!enablenavigationFee"
                  type="number"
                  step="0.01"
                  name="navagation_fee"
                  v-model="navigationFee"
                  required
                >
                  <div class="input-group-text"></div>
                </custom-input>
              </div>
              <div
                class="col-lg-3"
                v-if="airportInvoiceValues && airportInvoiceValues.day_light_fee"
              >
                <custom-input
                  name_ar="أستخدام الأضواء نهاراً"
                  @input="setTotal()"
                  :disabled="!enabledayLightFee"
                  readonly="readonly"
                  type="number"
                  step="0.01"
                  name="day_light_fee"
                  v-model="dayLightFee"
                  required
                >
                  <div class="input-group-text">
                    <input
                      type="checkbox"
                      name="enable_day_light_fee"
                      id=""
                      v-model="enabledayLightFee"
                      @input="setValue('dayLightFee', 100)"
                    />
                  </div>
                </custom-input>
              </div>
              <!-- <div class="col-lg-3" v-if="airportInvoiceValues && airportInvoiceValues.morning_light_fee">
                    <custom-input name_ar="أستخدام الأضواء ليلاً" @input="setTotal()" :disabled="!enablemorningLight"
                        readonly="readonly" type="number" step="0.01" name="morningLight_fee" v-model="morningLight" required>
                        <div class="input-group-text">
                        <input type="checkbox" name="enable_morningLight_fee" id="" v-model="enablemorningLight"
                            @input="setValue('morningLight',100)">
                        </div>
                    </custom-input>
                    </div> -->
              <div
                class="col-lg-3"
                v-if="airportInvoiceValues && airportInvoiceValues.sky_walk_fee"
              >
                <custom-input
                  name_ar="أستخدام الجسور الهوائية"
                  @input="setTotal()"
                  :disabled="!enableskyWalkFee"
                  readonly="readonly"
                  type="number"
                  step="0.01"
                  name="skyWalkFee_fee"
                  v-model="skyWalkFee"
                  required
                >
                  <div class="input-group-text">
                    <input
                      type="checkbox"
                      name="enable_skyWalkFee_fee"
                      id=""
                      v-model="enableskyWalkFee"
                      @input="setValue('skyWalkFee', 300)"
                    />
                  </div>
                </custom-input>
              </div>
              <div
                class="col-lg-3"
                v-if="airportInvoiceValues && airportInvoiceValues.sky_walk_power_fee"
              >
                <custom-input
                  name_ar="أستخدام جهاز الطاقة بالجسر"
                  @input="setTotal()"
                  :disabled="!enableskyWalkPowerFee"
                  type="number"
                  step="0.01"
                  name="sky_walk_power_fee"
                  v-model="skyWalkPowerFee"
                  required
                >
                  <div class="input-group-text">
                    <input
                      type="checkbox"
                      name="enablesky_walk_power_fee"
                      id=""
                      v-model="enableskyWalkPowerFee"
                      @input="setValue('skyWalkPowerFee', 50)"
                    />
                  </div>
                </custom-input>
              </div>
              <div
                class="col-lg-3"
                v-if="airportInvoiceValues && airportInvoiceValues.waiting_fee"
              >
                <custom-input
                  name_ar="رسوم موقف رجال أعمال"
                  @input="setTotal()"
                  :disabled="!enablevipParkingFee"
                  readonly="readonly"
                  type="number"
                  step="0.01"
                  name="vip_parking_fee"
                  v-model="vipParkingFee"
                  required
                >
                  <div class="input-group-text">
                    <input
                      type="checkbox"
                      name="enable_vip_parking_fee"
                      id=""
                      v-model="enablevipParkingFee"
                      @input="setValue('vipParkingFee', 500)"
                    />
                  </div>
                </custom-input>
              </div>
              <div
                class="col-lg-3"
                v-if="airportInvoiceValues && airportInvoiceValues.waiting_fee"
              >
                <custom-input
                  name_ar="رسوم الانتظار"
                  @input="setTotal()"
                  :disabled="!enablewaitingFee"
                  readonly="readonly"
                  type="number"
                  step="0.01"
                  name="waiting_fee"
                  v-model="waitingFee"
                  required
                >
                  <div class="input-group-text">
                    <input
                      type="checkbox"
                      disabled
                      name="enable_waiting_fee"
                      id=""
                      v-model="enablewaitingFee"
                      @input="setValue('waitingFee', setWatingFees())"
                    />
                  </div>
                </custom-input>
              </div>
              <div
                class="col-lg-3"
                v-if="airportInvoiceValues && airportInvoiceValues.overnight_fee"
              >
                <custom-input
                  name_ar="رسوم الإيواء"
                  @input="setTotal()"
                  :disabled="!enableovernightFee"
                  readonly="readonly"
                  type="number"
                  step="0.01"
                  name="overnight_fee"
                  v-model="overnightFee"
                  required
                >
                  <div class="input-group-text">
                    <input
                      type="checkbox"
                      disabled
                      name="enable_overnight_fee"
                      id=""
                      v-model="enableovernightFee"
                      @input="setValue('overnightFee', overnightFees())"
                    />
                  </div>
                </custom-input>
              </div>
              <div
                class="col-lg-3 row"
                v-if="airportInvoiceValues && airportInvoiceValues.cars"
              >
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="cars_count" class="text-primary"
                      >عدد سيارات الإطفاء</label
                    >
                    <v-select v-model="carsCount" @input="changeCars" :options="cars_counts" label="name" dir="rtl"></v-select>

                  </div>
                </div>
                <div
                  class="col-lg-6"
                  v-if="
                    airportInvoiceValues && airportInvoiceValues.firefighting_service_fee
                  "
                >
                  <custom-input
                  name_ar="رسوم سيارات الإطفاء"
                    readonly="readonly"
                    type="number"
                    step="0.01"
                    name="firefighting_service_fee" 
                    v-model="firefightingServiceFee"
                    required
                  />
                </div>
              </div>
              <div
                class="col-lg-3"
                v-if="
                  airportInvoiceValues && airportInvoiceValues.ground_guidance_service_Fee
                "
              >
                <custom-input
                  name_ar="خدمة الإرشاد الأرضي"
                  @input="setTotal()"
                  :disabled="!enablegroundGuidanceServiceFee"
                  readonly="readonly"
                  type="number"
                  step="0.01"
                  name="ground_guidance_service_fee"
                  v-model="groundGuidanceServiceFee"
                  required
                >
                  <div class="input-group-text">
                    <input
                      type="checkbox"
                      name="enable_ground_guidance_service_fee"
                      id=""
                      v-model="enablegroundGuidanceServiceFee"
                      @input="setValue('groundGuidanceServiceFee', 50)"
                    />
                  </div>
                </custom-input>
              </div>

              <!-- <div class="col-lg-3">
                <custom-input
                  name_ar="الدمغة"
                  @input="setTotal()"
                  readonly="readonly"
                  :disabled="!enablestamp"
                  type="number"
                  step="0.01"
                  name="stamp_fee"
                  v-model="stampFee"
                  required
                >
                </custom-input>
              </div> -->
              <div class="col-lg-3">
                <custom-input
                  name_ar="تخفيض"
                  @input="setTotal()"
                  :disabled="!enablediscount"
                  type="number"
                  step="0.01"
                  name="discount"
                  v-model="discount"
                  required
                >
                  <div class="input-group-text">
                    <input
                      type="checkbox"
                      name="enable_discount"
                      id=""
                      v-model="enablediscount"
                      @input="setValue('discount', 0)"
                    />
                  </div>
                </custom-input>
              </div>
              <div class="col-lg-3">
                <custom-input
                  name_ar="سعر الصرف"
                  @input="setTotal()"
                  readonly="true"
                  :disabled="true"
                  type="number"
                  step="0.01"
                  name="usdExchange"
                  v-model="usdExchange"
                  required
                />
              </div>
              <div class="col-12">
                <table class="table table-bordered bg-success text-white">
                  <thead>
                    <!-- <tr>
                      <th>الإجمالي</th>
                      <td class="text-center">
                        <h5>{{ total }} د.ل</h5>
                      </td>
                      <th>Sub Total</th>
                    </tr> -->
                    <!-- <tr>
                      <th>إجمالي الدمغة</th>
                      <td class="text-center">
                        <h5>{{ stampFee }} د.ل</h5>
                      </td>
                      <th>Stamp Total</th>
                    </tr> -->
                    <tr>
                      <th>الإجمالي النهائي</th>
                      <td class="text-center">
                        <h5>{{ total }} د.ل</h5>
                      </td>
                      <th>Grand Total</th>
                    </tr>
                    <tr>
                      <th>الإجمالي النهائي بالدولار</th>
                      <td class="text-center">
                        <h5>{{ usdTotal }} $</h5>
                      </td>
                      <th>Grand Total USD</th>
                    </tr>
                  </thead>
                </table>
              </div>
              <div class="col-1">
                <button class="btn btn-primary" type="submit">حفظ</button>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12">
          <div class="alert alert-danger" v-if="errors.length">
            <div class="">يمكن ان تكون العملية مكررة او موجودة مسبقا</div>
          </div>
        </div>
        <!-- Modal -->
        <div
          class="modal fade"
          id="exampleModal"
          tabindex="-1"
          role="dialog"
          aria-labelledby="exampleModalLabel"
          aria-hidden="true"
        >
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">رســـالة نظام</h5>
                <button
                  type="button"
                  class="close"
                  data-dismiss="modal"
                  aria-label="Close"
                >
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <h5 class="text-center">
                  تم تحديث الفاتورة بنجاح <i class="fa fa-check"></i>
                </h5>
              </div>
              <div class="modal-footer" v-if="success">
                <button
                  type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal"
                  @click="closeModal"
                >
                  اغلاق
                </button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import moment from "moment";
import { off } from "process";

import { getDate, timeInRange } from "../../functions";
export default {
  props: ["page", "uid"],
  data() {
    return {
      isLoading: true,
      createDate: new Date().toISOString().slice(0,10),
      depositNumber: "",
      departureMinute: "",
      departureHour: "",
      arrivalMinute: "",
      arrivalHour: "",
      cashPaid: "",
      stamp: "",
      flightCompany: null,
      flightCompanies: [],
      airplane: null,
      airplanes: [],
      arrivalTime: null,
      departureTime: null,
      totalMinutes: null,
      totalHours: null,
      landingFee: 0,
      enableLandingFee: true,
      navigationFee: 0,
      enablenavigationFee: false,
      brefingFee: 0,
      enablebrefingFee: false,
      dayLightFee: 0,
      enabledayLightFee: false,
      morningLight: 0,
      enablemorningLight: false,
      skyWalkFee: 0,
      enableskyWalkFee: false,
      skyWalkPowerFee: 0,
      enableskyWalkPowerFee: false,
      parkingFee: 0,
      enableparkingFee: false,
      vipParkingFee: 0,
      enablevipParkingFee: false,
      waitingFee: 0,
      enablewaitingFee: false,
      overnightFee: 0,
      enableovernightFee: false,
      groundGuidanceServiceFee: 0,
      enablegroundGuidanceServiceFee: false,
      discount: 0,
      enablediscount: false,
      stamp: 0,
      stampFee: 0,
      enablestamp: true,
      firefightingServiceFee: 0,
      carsCount: {name: 'بدون', count: 0},
      usdExchange: 0,
      total: 0,
      fullTotal: 0,
      usdTotal: 0,
      pledgeNumber: null,
      airportInvoiceValues: null,
      BillId: null,
      timeRange: null,
      airplane_model_weight: null,
      airplane_model_name: null,
      newOverNight: null,
      success: false,
      airplane_weight: null,
      validated: true,
      errorTime: false,
      rented: false,
      errors: [],
      cars_counts: [{name: 'بدون', count: 0},{name: 'سيارة 1', count: 1},{name: 'سيارة 2', count: 2}],
    };
  },
  methods: {
    onSubmit(e) {
      e.preventDefault();
      let _this = this;
      let data = {
        airplane_model_weight: this.airplane ? this.airplane.airplane_model.weight : null,
        airplane_model_name: this.airplane ? this.airplane.airplane_model.name : null,
        create_date: this.createDate,
        deposit_number: this.depositNumber,
        departure_minute: this.departureMinute,
        departure_hour: this.departureHour,
        arrival_minute: this.arrivalMinute,
        arrival_hour: this.arrivalHour,
        cash: this.cashPaid ? true : false,
        stamp: this.stamp ? true : false,
        flight_company_id: this.flightCompany ? this.flightCompany.id : null,
        airplane_id: this.airplane ? this.airplane.id : null,
        arrival_time: this.arrivalTime,
        departure_time: this.departureTime,
        total_minutes: this.totalMinutes,
        total_hours: this.totalHours,
        landing_fee: this.landingFee,
        navigation_fee: this.navigationFee,
        brefing_fee: this.brefingFee,
        day_light_fee: this.dayLightFee,
        morning_light_fee: this.morningLight,
        sky_walk_fee: this.skyWalkFee,
        sky_walk_power_fee: this.skyWalkPowerFee,
        parking_fee: this.parkingFee,
        vip_parking_fee: this.vipParkingFee,
        waiting_fee: this.waitingFee,
        overnight_fee: this.overnightFee,
        ground_guidance_service_Fee: this.groundGuidanceServiceFee,
        discount: this.discount,
        stamp_fee: this.stampFee,
        navagation_fee: this.navigationFee,
        firefighting_service_fee: this.firefightingServiceFee,
        cars: this.carsCount.count,
        usd_exchange_rate: this.usdExchange,
        total: this.total,
        full_total: this.fullTotal,
        usd_total: this.usdTotal,
        type: "bill",
        rented: this.rented,
        id: this.uid,
      };

      if (this.validated) {
        this.isLoading = true;
        this.$instance
          .post(`/bills/${this.uid}/update`, data)

          .then((res) => {
            this.isLoading = false;
            if (!res.data.errors) {
              $("#exampleModal").modal("show");
              _this.subject = null;
              _this.body = null;
              _this.airport = null;
              _this.user = null;
              _this.users = [];
              setTimeout(() => {
                this.success = true;
              }, 20);
            } else {
              this.errors = res.data.errors;
              setTimeout(() => {
                this.errors = [];
              }, 1800);
            }
          });
      } else {
      }
    },
    isRented() {
      this.getAirplanes();
      this.airplane = null;
    },
    validateDate() {
      if (this.departureTime && this.arrivalTime) {
        let departure_date = new Date(this.departureTime);
        let arrival_date = new Date(this.arrivalTime);
        if (departure_date > arrival_date) {
          this.errorTime = true;
          this.validated = false;
        } else {
          if (this.arrivalTime == this.departureTime) {
            if (parseInt(this.departureHour) > parseInt(this.arrivalHour)) {
              this.errorTime = true;
              this.validated = false;
            } else {
              this.errorTime = false;
              this.validated = true;
            }
          } else {
            this.errorTime = false;
            this.validated = true;
          }
        }
      }
    },
    anotherBill() {
      $("#exampleModal").modal("hide");
      this.resetValues();
      $(window).scrollTop(0);
    },
    closeModal() {
      location.href = "/landing-bills?status_id=1&in_airport=1";
    },
    getCompanies() {
      let services = 0;
      this.resetFlightsData();
      let _this = this;
      this.isLoading = true;
      this.$instance
        .get("/companies/" + services)
        .then((res) => {
          _this.flightCompanies = res.data.data;
        })
        .then(() => {
          _this.isLoading = false;
        });
      this.isLoading = true;
      this.$instance
        .get("/airports/info")
        .then((res) => {
          _this.airportInvoiceValues = res.data.data.airport.invoice_value;
          // _this.BillId = res.data.data.last_bill_id;
          _this.timeRange = res.data.data.time_range;
        })
        .then(() => {
          _this.isLoading = false;
        });
    },
    getAirplanes() {
      let _this = this;
      this.isLoading = true;
      this.$instance
        .get(
          `/companies/${_this.flightCompany.id}/airplanes${this.rented ? "?all=1" : ""}`
        )
        .then((res) => {
          _this.airplanes = res.data.data;
        })
        .then(() => {
          _this.isLoading = false;
        });
    },
    resetFlightsData() {
      this.flightCompany = null;
      this.flightCompanies = [];
      this.airplane = null;
      this.airplanes = [];
    },

    validationTime() {
      if (this.departureTime) {
        let dateArrayDeparture = this.departureTime.split("-");
        if (dateArrayDeparture[0].length > 4) {
          this.departureTime = null;
        }
      }

      if (this.arrivalTime) {
        let dataArrayArrival = this.arrivalTime.split("-");
        if (dataArrayArrival[0].length > 4) {
          this.arrivalTime = null;
        }
      }
    },

    CalculateHours() {
      this.validationTime();
      if (this.arrivalHour) {
        if (this.arrivalHour > 23) {
          this.arrivalHour = 23;
        }
      }

      if (this.departureHour) {
        if (this.departureHour > 23) {
          this.departureHour = 23;
        }
      }

      if (this.arrivalMinute) {
        if (this.arrivalMinute > 59) {
          this.arrivalMinute = 59;
        }
      }

      if (this.departureMinute) {
        if (this.departureMinute > 59) {
          this.departureMinute = 59;
        }
      }

      if (
        this.arrivalTime &&
        this.arrivalHour &&
        this.arrivalMinute &&
        this.departureTime &&
        this.departureHour &&
        this.departureMinute
      ) {
        let arrivalTimestamp = `${this.arrivalTime} ${this.arrivalHour}:${this.arrivalMinute}`;
        let departureTimestamp = `${this.departureTime} ${this.departureHour}:${this.departureMinute}`;
        var arrivalTime = new Date(arrivalTimestamp);
        var departureTime = new Date(departureTimestamp);
        var diffMs = arrivalTime - departureTime;
        var diffDays = Math.floor(diffMs / 86400000);
        var diffHrs = Math.floor((diffMs % 86400000) / 3600000);
        var diffMins = Math.round(((diffMs % 86400000) % 3600000) / 60000);
        this.totalMinutes = Math.abs(diffMins);
        this.totalHours = Math.abs(diffHrs) + Math.abs(diffDays * 24);
      }
      // this.setNavigationFee();
      this.setTotal();
    },
    setValue(obj, value) {
      if (!this[`enable${obj}`]) {
        this[obj] = parseFloat(value).toFixed(3);
      } else {
        this[obj] = 0;
      }
      this.setTotal();
    },
    setWatingFees() {
      this.waitingFee = 0;
      let total = 0;
      let totalHours = this.totalHours >= 12 ? 12 : this.totalHours;
      let originWeight = this.airplane
        ? this.airplane.airplane_model.weight
        : this.airplane_weight;
      let weight = this.airplane
        ? this.airplane.airplane_model.weight
        : this.airplane_weight;

      if (totalHours < 12) {
        if (this.totalMinutes >= 1) {
          totalHours += 1;
        }
      }

      if (this.totalHours) {
        let total = 0;

        if (weight > 150) {
          total += (weight - 150) * 0.7;
          weight -= weight - 150;
        }

        if (weight >= 75) {
          total += (weight - 75) * 0.9;
          weight -= weight - 75;
        }

        if (weight >= 25) {
          total += (weight - 25) * 1.1;
          weight -= weight - 25;
        }
        if (weight > 0) {
          total += weight * 1.3;
        }

        let totalDeduction = 0;

        if (totalHours <= 2) {
          totalDeduction = 0;
        }
        if (totalHours > 2 && totalHours <= 6) {
          totalDeduction = (totalHours - 2) * total;
        }

        if (totalHours > 6) {
          totalDeduction = (totalHours - 6) * 0.5 * total;
          totalDeduction += 4 * total;
        }
        // if (totalDeduction < 100 && totalHours > 2) {
        //   totalDeduction = 100;
        // }

        if (originWeight < 25 && totalHours <= 2) {
          totalDeduction = 0;
        }
        if (totalDeduction > 0) {
          this.enablewaitingFee = true;
        }
        this.waitingFee = parseFloat(totalDeduction).toFixed(3);
      }
      // waitingFee
    },
    overnightFees() {
      var total = 0;
      var totalHours = parseInt(this.totalHours);
      if (totalHours - 12 == 0) {
        if (this.totalMinutes >= 1) {
          totalHours = totalHours + 1;
        }
      }
      if (totalHours - 12 > 0) {
        let weight = this.airplane
        ? this.airplane.airplane_model.weight
        : parseFloat(this.airplane_weight);
        let total = 0;

        if (weight > 150) {
          total += (weight - 150) * 4;
          weight -= weight - 150;
        }

        if (weight >= 75) {
          total += (weight - 75) * 5;
          weight -= weight - 75;
        }

        if (weight >= 25) {
          total += (weight - 25) * 6;
          weight -= weight - 25;
        }
        if (weight > 0) {
          total += weight * 7;
        }

        total *= this.clacDaysofBill();
        if (total < 100) {
          total = 100;
        }
        this.enableovernightFee = true;
        this.overnightFee = total.toFixed(3);
      } else {
        this.overnightFee = 0;
      }
    },
    clacDaysofBill() {
      let totalMinutes = this.totalHours * 60 + this.totalMinutes;
      let totalHours = Math.ceil(totalMinutes / 60);



      if (totalHours - 12 > 0) {
        var detect = totalHours - 12;
        var process = Math.ceil(detect / 24);
        var totalDays = process;
      } else {
        var totalDays = Math.floor(totalHours / 24);
      }

      

      var result = totalHours < 12 ? 0 : totalDays;
      return result;
    },
    calcOverNight() {
      this.overnightFees();
    },
    between(x, min, max) {
      return x >= min && x <= max;
    },

    unDisabledNavigationFee() {
      this.$instance.get("/timing").then((res) => {
        let data = res.data.data.times;
        let month = data.find((m) => m.month == moment(this.departureTime).format("M"));
        let first = [month.first_half_sun_set, month.first_half_sun_rise];
        let second = [month.second_half_sun_set, month.second_half_sun_rise];
        let hours_number_departure =
          this.departureHour < 10 ? `0${this.departureHour}` : this.departureHour;
        let hours_number_arrival =
        this.arrivalHour < 10 ? `0${this.arrivalHour}` : this.arrivalHour;

        let dayNumberDeparture = this.departureTime ? this.departureTime.split("-")[2] : "";
        let dayNumberArrival = this.arrivalTime ? this.arrivalTime.split("-")[2] : "";
        if (dayNumberDeparture >= 15 || dayNumberArrival >= 15) {
          let startHour = first[0];
          let endHour = first[1];

          if (parseInt(startHour.split(":")[0]) - 1 == hours_number_departure || parseInt(startHour.split(":")[0]) - 1 == hours_number_arrival) {
            if (parseInt(this.departureMinute) >= 1) {
              hours_number_departure = parseInt(hours_number_departure) + 1;
            }

            if (parseInt(this.arrivalMinute) >= 1) {
              hours_number_arrival = parseInt(hours_number_arrival) + 1;
            }

          }


          if (hours_number_departure < parseInt(endHour.split(":")[0]) || hours_number_arrival < parseInt(endHour.split(":")[0])) {
            if (parseInt(endHour.split(":")[0]) - 1 == hours_number_departure || parseInt(endHour.split(":")[0]) - 1 == hours_number_arrival) {
              if (parseInt(this.departureMinute) >= 1) {
                hours_number_departure = parseInt(hours_number_departure) + 1;
              }

              if (parseInt(this.arrivalMinute) >= 1) {
                hours_number_arrival = parseInt(hours_number_arrival) + 1;
              }
            }
          }


          if (
            (hours_number_departure < parseInt(endHour.split(":")[0]) ||
            hours_number_departure >= parseInt(startHour.split(":")[0]))

            ||

            (hours_number_arrival < parseInt(endHour.split(":")[0]) ||
            hours_number_arrival >= parseInt(startHour.split(":")[0]))


          ) {
            this.enablenavigationFee = true;
            this.navigationFee = parseFloat(this.landingFee / 4).toFixed(3);
          } else {
            this.enablenavigationFee = false;
            this.navigationFee = 0;
          }

        } else {
          let startHour = second[0];
          let endHour = second[1];
          if (
            (hours_number_departure < parseInt(endHour.split(":")[0]) ||
            hours_number_departure >= parseInt(startHour.split(":")[0]))

            ||

            (hours_number_arrival < parseInt(endHour.split(":")[0]) ||
            hours_number_arrival >= parseInt(startHour.split(":")[0]))
          ) {
            this.enablenavigationFee = true;
            this.navigationFee = parseFloat(this.landingFee / 4).toFixed(3);
          } else {
            this.enablenavigationFee = false;
            this.navigationFee = 0;
          }
        }
      });
    },
    setNavigationFee() {
      if (
        timeInRange(
          `${this.departureTime} ${this.departureHour}:${this.departureMinute}`,
          this.timeRange
        )
      ) {
        this.navigationFee = parseFloat(this.landingFee / 4).toFixed(3);
      } else {
        this.navigationFee = 0;
      }
    },
    setTotal() {
      let weight = this.airplane
        ? this.airplane.airplane_model.weight
        : this.airplane_weight;
      if (weight > 2.5) {
        this.setLandingFee();
        this.setWatingFees();
        this.overnightFees();
        this.unDisabledNavigationFee();
        this.total = 0;
        this.usdTotal = 0;
        this.fullTotal = 0;
        let total = 0;
        total =
          parseFloat(this.landingFee) +
          parseFloat(this.navigationFee) +
          parseFloat(this.dayLightFee) +
          parseFloat(this.morningLight) +
          parseFloat(this.skyWalkFee) +
          parseFloat(this.skyWalkPowerFee) +
          parseFloat(this.parkingFee) +
          parseFloat(this.vipParkingFee) +
          parseFloat(this.waitingFee) +
          parseFloat(this.overnightFee) +
          parseFloat(this.groundGuidanceServiceFee) +
          parseFloat(this.firefightingServiceFee);

        total -= this.discount;
        this.total = parseFloat(total).toFixed(3);

        if (this.total >= 1000) {
          this.fullTotal = parseFloat(this.total);
          this.fullTotal = parseFloat(this.fullTotal).toFixed(3);
        } else {
          // this.stampFee = 0;
          this.fullTotal = parseFloat(this.total).toFixed(3);
        }
        if (total > 0 && this.usdExchange > 0) {
          this.usdTotal = parseFloat(this.fullTotal) / parseFloat(this.usdExchange);
          this.usdTotal = parseFloat(this.usdTotal).toFixed(3);
        } else {
          this.usdTotal = 0;
        }

        this.calcOverNight();
        this.clacStamp();
        this.validateDate();
      }
    },
    setLandingFee() {
      this.landingFee = 0;
      let weight = this.airplane
        ? this.airplane.airplane_model.weight
        : this.airplane_weight;
      let total = 0;
      if (weight > 150) {
        total += (weight - 150) * 5.5;
        weight -= weight - 150;
      }

      if (weight >= 75) {
        total += (weight - 75) * 4;
        weight -= weight - 75;
      }

      if (weight >= 25) {
        total += (weight - 25) * 3;
        weight -= weight - 25;
      }
      if (weight > 0) {
        total += weight * 2;
      }

      if (total < 100) {
        total = 100;
      }
      this.landingFee = total;
    },

    resetValues() {
      this.isLoading = false;
      this.createDate =  new Date().toISOString().slice(0,10);
      this.depositNumber = "";
      this.departureMinute = "";
      this.departureHour = "";
      this.arrivalMinute = "";
      this.arrivalHour = "";
      this.cashPaid = "";
      this.stamp = "";
      this.flightCompany = null;
      this.flightCompanies = [];
      this.airplane = null;
      this.airplanes = [];
      this.arrivalTime = null;
      this.departureTime = null;
      this.totalMinutes = null;
      this.totalHours = null;
      this.landingFee = 0;
      this.enableLandingFee = true;
      this.navigationFee = 0;
      this.enablenavigationFee = true;
      this.brefingFee = 0;
      this.enablebrefingFee = false;
      this.dayLightFee = 0;
      this.enabledayLightFee = false;
      this.morningLight = 0;
      this.enablemorningLight = false;
      this.skyWalkFee = 0;
      this.enableskyWalkFee = false;
      this.skyWalkPowerFee = 0;
      this.enableskyWalkPowerFee = false;
      this.parkingFee = 0;
      this.enableparkingFee = false;
      this.vipParkingFee = 0;
      this.enablevipParkingFee = false;
      this.waitingFee = 0;
      this.enablewaitingFee = false;
      this.overnightFee = 0;
      this.enableovernightFee = false;
      this.groundGuidanceServiceFee = 0;
      this.enablegroundGuidanceServiceFee = false;
      this.discount = 0;
      this.enablediscount = false;
      this.stamp = 0;
      this.stampFee = 0;
      this.enablestamp = true;
      this.firefightingServiceFee = 0;
      this.carsCount = {name: "بدون", count: 0};
      this.usdExchange = 0;
      this.total = 0;
      this.fullTotal = 0;
      this.usdTotal = 0;
      this.pledgeNumber = null;
      this.airportInvoiceValues = null;
      this.BillId = null;
      this.timeRange = null;
      this.airplane_model_weight = null;
      this.airplane_model_name = null;
      this.newOverNight = null;

      this.unDisabledNavigationFee();
      this.getCompanies();
    },
    changeCars() {
        this.firefightingServiceFee = this.carsCount.count * 75;
        this.setTotal();
    },
    clacStamp() {
      let total = this.total;
      let stampPercent = (5 / 1000) * total;
      let limition = Math.floor(stampPercent * 100) / 100;
      let number = limition.toFixed(3).split(".");
      let final = 0;
      if (number[1] >= 5) {
        final = (parseInt(number[0]) + 1).toFixed() + "." + "0";
      } else {
        final = number[0] + "." + "5";
      }

      this.stampFee = parseFloat(final);
      this.fullTotal = parseFloat(this.total) + parseFloat(this.stampFee);
    },
  },
  mounted() {
    this.unDisabledNavigationFee();
    this.getCompanies();

    let _this = this;
    _this.$instance.get("/currencies").then((res) => {
      this.usdExchange = res.data.currencies.find((c) => c.name == "dollar").value;
    });

    if (this.uid) {
      this.isLoading = true;
      let _this = this;
      _this.$instance.get(`/payment/${_this.uid}/get`).then((res) => {
        _this.createDate = res.data.create_date;
        _this.flightCompany = res.data.flight_company;
        _this.getAirplanes();
        _this.airplane = res.data.airplane;
        _this.depositNumber = res.data.deposit_number;
        _this.landingFee = parseFloat(res.data.landing_fee);
        _this.arrivalTime = res.data.arrival_time;
        _this.departureTime = res.data.departure_time;
        _this.departureHour = parseInt(res.data.departure_hour);
        _this.departureMinute = parseInt(res.data.departure_minute);
        _this.arrivalHour = parseInt(res.data.arrival_hour);
        _this.arrivalMinute = parseInt(res.data.arrival_minute);
        // _this.totalHours = parseInt(res.data.total_hours);
        // _this.totalMinutes = parseInt(res.data.total_minutes);
        _this.CalculateHours();
        _this.dayLightFee = parseFloat(res.data.day_light_fee);
        _this.morningLight = parseFloat(res.data.morning_light_fee);
        _this.navigationFee = parseFloat(res.data.navagation_fee);
        _this.discount = parseFloat(res.data.discount);
        _this.skyWalkFee = parseFloat(res.data.sky_walk_fee);
        _this.enablediscount = res.data.discount ? true : false;
        _this.firefightingServiceFee = parseFloat(res.data.firefighting_service_fee);
        _this.vipParkingFee = parseFloat(res.data.vip_parking_fee);
        _this.enablevipParkingFee = res.data.vip_parking_fee ? true : false;
        _this.groundGuidanceServiceFee = parseFloat(res.data.ground_guidance_service_Fee);
        _this.createDate = res.data.create_date;
        _this.enablegroundGuidanceServiceFee = res.data.ground_guidance_service_Fee
          ? true
          : false;
        _this.waitingFee = parseFloat(res.data.waiting_fee);
        _this.carsCount = this.cars_counts.find(c => c.count == res.data.cars);
        _this.total = parseFloat(res.data.total);
        _this.usdExchange = parseFloat(res.data.usd_exchange_rate);
        _this.skyWalkPowerFee = parseFloat(res.data.sky_walk_power_fee);
        _this.fullTotal = parseFloat(res.data.full_total);
        _this.BillId = res.data.id;
        _this.rented = res.data.rented ? true : false;
        _this.setTotal();
        _this.getAirplanes();
      });
    }
  },
  watch: {
    landingFee: function (v) {},
    // carsCount: function (v) {
    //   this.firefightingServiceFee = this.carsCount * 75;
    //   this.setTotal();
    // },
  },
};
</script>

<style></style>
