<template>

    <div class="row">
        <div class="col-12">
            <div class="row  mb-2">
                <div class="col-4 text-left">
                    عرض {{serverParams.from}} - {{serverParams.to}} من {{serverParams.total}}
                </div>
                <div class="col-8 ">
                    <div class="btn-group float-right">
                        <button @click="goToPreviousPage()" :disabled="serverParams.disablePreviousBtn" type="button"
                            class="btn btn-sm btn-success waves-effect">السابق <i class="fa fa-chevron-right"></i>
                        </button>
                        <button @click="goToNextPage()" :disabled="serverParams.disableNextBtn" type="button"
                            class="btn btn-sm btn-success waves-effect"><i class="fa fa-chevron-left"></i>
                            التالي</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <!-- Left sidebar -->
            <div class="email-leftbar card">


                <div class="">
                    <div class="mail-list m-t-10" dir="rtl">
                        <a @click="setType('inbox')" :class="{'click':true,'active':type == 'inbox'}" ><span class="float-right">{{inboxCount}}</span> <i class="ti-archive mr-2"></i>  الوارد </a>
                        <a @click="setType('sent')" :class="{'click':true,'active':type == 'sent'}" ><span class="  float-right">{{sentCount}}</span><i  class="ti-location-arrow mr-2"></i> الصادر </a>
                        <a @click="setType('deleted')" :class="{'click':true,'active':type == 'deleted'}" > <span class="  float-right">{{deletedCount}}</span><i class="ti-trash mr-2"></i>   محذوف</a>
                    </div>
                </div>


            </div>

            <!-- End Left sidebar -->

            <!-- Right Sidebar -->
            <div class="email-rightbar mb-3">

                <div class="card">

                    <div class="row p-3">
                        <div class="col-lg-4">
                            <form role="search" class="email-inbox">
                                <div class="form-group mb-0">
                                    <input type="text" class="form-control rounded" v-on:keyup="search()"
                                        v-model="serverParams.queryString" placeholder="أبحث من هنا ...">
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-8">
                            <div class="btn-toolbar float-lg-right" role="toolbar">
                                <div class="btn-group mo-mb-2">
                                    <custom-modal id="new_message" type="primary" title="إنشاء رسالة">
                                        <a slot="btn"><i class="fa fa-plus mx-1"></i></a>
                                        <div slot="body">
                                            <form @submit.prevent="onSubmit">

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
                                                        <select class="form-control  text-right" v-model="airport"
                                                            @change="getUsers" id="airport" required name="airport">
                                                            <option v-for="selectedAirport in airports"
                                                                :key="selectedAirport.id" :value="selectedAirport.id">
                                                                {{selectedAirport.name}}</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group" v-if="users.length">
                                                        <label for="user" class="text-primary">المستخدم</label>
                                                        <select class="form-control  text-right" v-model="user"
                                                            id="user" required name="user">
                                                            <option v-for="user in users" :key="user.id"
                                                                :value="user.id">{{user.name}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <custom-input name_ar="العنوان" name="subject" v-model="subject"
                                                    required />
                                                <custom-input name_ar="المحتوى" name="body" v-model="body"
                                                    input-type="textarea" required />

                                                <div class="btn-toolbar form-group mb-0">
                                                    <div class="">
                                                        <button class="btn btn-primary waves-effect waves-light"> <i
                                                                class="fab fa-telegram-plane m-l-10" type="submit"></i>
                                                            <span>إرسال</span></button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </custom-modal>
                                    <custom-modal id="delete_seelcted_message" v-if="type == 'inbox'" :disabled="selectedMessages.length<=0"
                                        type="danger" title="حذف الرسائل المحددة">
                                        <a slot="btn"><i class="far fa-trash-alt"></i></a>
                                        <div slot="body">
                                            <h5 class="text-center text-danger">تأكيد حذف الرسائل المحددة</h5>
                                            <div class="text-center">
                                                <button class="text-center btn btn-sm btn-danger"
                                                    @click="deleteSelectedMessages">حذف</button>
                                            </div>
                                        </div>
                                    </custom-modal>



                                </div>



                            </div>
                        </div>

                    </div>

                    <ul class="message-list" v-if="messages.length">

                        <!-- start 1 -->
                        <li v-for="(message,index ) in messages" :key="index">
                            <div class="col-mail col-mail-1">
                                <div class="checkbox-wrapper-mail"  v-if="type == 'inbox'">
                                    <input type="checkbox" :id="`ind_${index}`" :value="message.id"
                                        v-model="selectedMessages">
                                    <label :for="`ind_${index}`" class="toggle"></label>
                                </div>
                                <a href="#" class="title">
                                    <img class="mr-3 rounded-circle float-left mt-2"
                                        src="assets/images/users/user-1.jpg" alt="" height="40">
                                    <h6 class="mb-0"> {{message.user ? message.user.name :''}} </h6>
                                    <p class="text-muted mt-1 mb-0">
                                        {{moment(message.created_at).locale('ar-ly').format('LL')}}</p>
                                </a>
                            </div>
                            <div class="col-mail col-mail-2">

                                <a href="#" class="subject">
                                    <h6 class="mb-0"> {{message.subject}} </h6>
                                    <p class="text-muted mt-1 mb-0" v-if="message.body">
                                        {{message.body}}
                                    </p>
                                </a>
                                <div class="date">

                                    <a href="">
                                        {{moment(message.created_at).locale('ar-ly').format('LT')}}
                                    </a>

                                </div>
                            </div>
                        </li>
                        <!-- end 1 -->



                    </ul>
                    <div class="nessage-list">
                        <block-ui v-if="loading" :loading="loading" />
                    </div>

                </div>
                <!-- card -->



            </div>
            <!-- end Col-9 -->

        </div>
    </div>
</template>

<script>
    import moment from "moment";
    export default {
        props: [],
        data() {
            return {
                inboxCount : 0,
                sentCount : 0,
                deletedCount : 0,
                type: "inbox",
                loading: true,
                subject: "",
                body: "",
                moment,
                messages: [],
                selectedMessages: [],
                airports: [],
                airport: null,
                users: [],
                user: null,
                isLoading: true,
                statistics:[],
                serverParams: {
                    queryString: "",
                    currentPage: 1,
                    from: 0,
                    to: 0,
                    disableNextBtn: false,
                    disablePreviousBtn: false,
                    perPage: 10,
                    total: null,
                },
            };
        },
        methods: {
            onSubmit(e) {
                e.preventDefault();
                let _this = this;
                let data = {
                    subject: this.subject,
                    body: this.body,
                    airport_id: this.airport,
                    user_id: this.user,
                };
                this.$instance
                    .post("/inbox", data)
                    .then((res) => {
                        console.log(res.data);
                    })
                    .then(() => {
                        _this.subject = null;
                        _this.body = null;
                        _this.airport = null;
                        _this.user = null;
                        _this.users = [];
                        document.getElementById("close_new_message").click();
                        _this.getMessages();
                    });
            },
            getMessages() {
                if (!this.serverParams.queryString) {
                    this.loading = true;
                }
                let _this = this;
                this.$instance
                    .get(
                        `/inbox?page=${this.serverParams.currentPage}&type=${this.type}&q=${this.serverParams.queryString}&per-page=${this.serverParams.perPage}`
                    )
                    .then((res) => {
                        _this.serverParams.total = res.data.data.total;
                        _this.serverParams.from = res.data.data.from;
                        _this.serverParams.to = res.data.data.to;
                        _this.messages = res.data.data.data;
                    }).then(() => {
                        _this.disableBtns();
                        _this.loading = false;
                        scroll(0, 0);
                    });
                    if (!this.serverParams.queryString) {
                    this.loading = true;
                }
                this.$instance.get('/inbox/statistics').then((res)=>{
                    _this.inboxCount = res.data.data.inbox_count
                    _this.sentCount = res.data.data.sent_count
                    _this.deletedCount = res.data.data.deleted_count
                }) .then(() => {
                        _this.disableBtns();
                        _this.loading = false;
                        scroll(0, 0);
                    });
            },
            goToNextPage() {
                this.serverParams.currentPage = this.serverParams.currentPage + 1;
                this.getMessages();
            },
            goToPreviousPage() {
                this.serverParams.currentPage = this.serverParams.currentPage - 1;
                this.getMessages();
            },
            disableBtns() {
                if (this.serverParams.currentPage <= 1) {
                    this.serverParams.disablePreviousBtn = true;
                } else {
                    this.serverParams.disablePreviousBtn = false;
                }

                let total = this.serverParams.total;
                let perPage = this.serverParams.perPage;
                let nextPage = this.serverParams.currentPage + 1;

                if (nextPage > Math.ceil(total / perPage)) {
                    this.serverParams.disableNextBtn = true;
                } else {
                    this.serverParams.disableNextBtn = false;
                }
            },
            search() {
                setTimeout(() => {
                    this.getMessages();
                }, 200);
            },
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
            deleteSelectedMessages(e) {
                let _this = this;
                let data = {
                    messages_ids: this.selectedMessages,
                };
                this.$instance
                    .post("/inbox/delete", data)
                    .then((res) => { })
                    .then(() => {
                        _this.subject = null;
                        _this.body = null;
                        document.getElementById("close_delete_seelcted_message").click();
                        _this.getMessages();
                    });
            },
            setType(newType){
                this.type = newType;
                this.getMessages();
            }
        },
        mounted() {
            this.getMessages();
            this.getAirports();
        },
    };
</script>

<style>
</style>