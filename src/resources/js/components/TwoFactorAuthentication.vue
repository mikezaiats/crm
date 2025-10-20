<template>
	<div>
		<div v-for="(item, index) in availableData" :key="item.type">
			<div class="d-flex flex-md-row justify-content-between">
				<div>
					<div class="d-flex align-center mb-1">
						<div v-if="item.type === 'app'">
							<img class="img-fluid mr-2" :src="appImg" />
						</div>
						<div v-else-if="item.type === 'sms'">
							<img class="img-fluid mr-2" :src="smsImg" />
						</div>
						<div v-else-if="item.type === 'email'">
							<img class="img-fluid mr-2" :src="emailImg" />
						</div>

						<h4 class="font-weight-bold mb-0 mr-3 text-uppercase">
							{{ item.type }}
						</h4>

						<div class="d-flex">
							<div class="d-flex align-center" v-if="item.current && item.current.confirmed">
								<div class="mr-05 active-point"></div>
								<span class="text-success">{{ activeTrans }}</span>
							</div>
							<div class="d-flex align-center ml-1" v-if="item.current &&
                                item.current.confirmed &&
                                item.current.is_primary
                                ">
								<div class="mr-05 flash"></div>
								<span class="text-dark">{{ primaryTrans }}</span>
							</div>
						</div>
					</div>
				</div>

				<div class="text-right">
					<button v-if="item.current && item.current.confirmed" class="btn btn-dark btn-sm text-white c-btn-md mb-1" :class="{
			'btn-secondary':
				item.current && item.current.is_primary === 1,
		}" :disabled="item.current && item.current.is_primary == 1"
						@click="loadModalHandler(item, 'setPrimary')">
						{{ setPrimaryTrans }}
					</button>

					<button v-if="!item.current || (item.current && !item.current.confirmed)
			" @click="loadModalHandler(item, 'enable')" class="btn btn-dark btn-sm c-btn-md mb-1">
						{{ enableTrans }}
					</button>

					<button v-if="item.current && item.current.confirmed" @click="loadModalHandler(item, 'disable')"
						class="btn btn-danger btn-sm c-btn-md mb-1">
						{{ disableTrans }}
					</button>
				</div>
			</div>
			<div>
				<p v-if="item.type === 'app'">
					{{ authAppDescription }}
				</p>
				<p v-else-if="item.type === 'email'">
					{{ authEmailDescription }}
				</p>
				<p v-else-if="item.type === 'sms'">
					{{ authSmsDescription }}
				</p>
			</div>
			<hr v-if="index !== availableData.length - 1" />
		</div>

		<b-modal no-close-on-backdrop v-model="appModal" @hidden="onModalHidden" title="Verify OTP From App">
			<div v-if="appModalTitleMessage" class="mb-2">
				<b> {{ appModalTitleMessage }} </b>
			</div>
			<div class="text-center">
				<div v-if="appAction === 'enable'">
					<img :src="qr_code_url" alt="" />
					<div class="mb-2">
						<small>{{ secret }}</small>
					</div>
				</div>

				<div class="text-center form-group">
					<input v-model="otp" type="number" class="form-control"
						:class="failedAlert ? 'form-control is-invalid' : ''" minlength="6" maxlength="6" pattern="[0-9]{6}"
						:placeholder="enterOtpTrans" />
					<div v-if="failedAlert" class="has-error text-left font-weight-bold small" style="margin-top: 5px">
						{{ errorResponse }}
					</div>
				</div>
			</div>

			<div class="mt-1">
				<div v-if="successAlert" class="alert alert-success alert-icon-left alert-arrow-left alert-dismissible mb-1"
					role="alert">
					<span class="alert-icon"><i class="las la-check text-success"></i></span>
					<p class="mb-0">{{ response }}</p>
				</div>
			</div>

			<template #modal-footer>
				<b-button v-if="appAction === 'enable'" class="c-btn-md" :disabled="otp.length !== 6" variant="dark" @click="verify('app')">
					{{ verifyOtpTrans }}
				</b-button>
				<b-button v-if="appAction === 'disable'" class="c-btn-md" :disabled="otp.length !== 6" variant="dark"
					@click="disableUser2FA(deviceId, 'app')">
					{{ verifyOtpTrans }}
				</b-button>

				<b-button v-if="appAction === 'setPrimary'" class="c-btn-md" :disabled="otp.length !== 6" variant="dark"
					@click="setAsPrimary(deviceId, 'app')">
					{{ verifyOtpTrans }}
				</b-button>
			</template>
		</b-modal>

		<b-modal no-close-on-backdrop @hidden="onModalHidden" v-model="smsModal" title="OTP From SMS">
			<div v-if="smsModalTitleMessage" class="mb-1">
				<b> {{ smsModalTitleMessage }} </b>
			</div>
			<div class="mb-2">
				<p>
					{{ sendSmsPhoneTrans }}: <b>{{ user.phone }}</b>
				</p>

				<button :disabled="countdownStarted" class="btn btn-dark c-btn-md btn-block" @click="sendOTP('sms')">
					{{ generateCodeTrans }}
				</button>
			</div>
			<div class="text-center">
				<input v-model="otp" :disabled="!countdownStarted" type="number" class="form-control"
					:class="failedAlert ? 'form-control is-invalid' : ''" minlength="6" maxlength="6" pattern="[0-9]{6}"
					:placeholder="enterOtpTrans" />
				<div v-if="failedAlert" class="has-error text-left font-weight-bold small" style="margin-top: 5px">
					{{ errorResponse }}
				</div>
			</div>

			<div class="mt-1">
				<div v-if="successAlert" class="alert alert-success alert-icon-left alert-arrow-left alert-dismissible mb-1"
					role="alert">
					<span class="alert-icon">
						<i class="las la-check text-success"></i>
					</span>
					<p class="mb-0">{{ response }}</p>
				</div>
			</div>

			<template #modal-footer>
				<b-button v-if="smsAction === 'enable'" class="c-btn-md" :disabled="otp.length !== 6" variant="dark" @click="verify('sms')">
					{{ verifyOtpTrans }}
				</b-button>
				<b-button v-if="smsAction === 'disable'" class="c-btn-md" :disabled="otp.length !== 6" variant="dark"
					@click="disableUser2FA(deviceId, 'sms')">
					{{ verifyOtpTrans }} disable
				</b-button>

				<b-button v-if="smsAction === 'setPrimary'" class="c-btn-md" :disabled="otp.length !== 6" variant="dark"
					@click="setAsPrimary(deviceId, 'sms')">
					{{ verifyOtpTrans }}
				</b-button>
			</template>
		</b-modal>

		<b-modal no-close-on-backdrop @hidden="onModalHidden" v-model="emailModal" title="OTP From Email">
			<div v-if="emailModalTitleMessage" class="mb-1">
				<b> {{ emailModalTitleMessage }} </b>
			</div>
			<div class="mb-2">
				<p>
					{{ sendOtpToEmailTrans }}: <b>{{ user.email }}</b>
				</p>

				<!-- @click="enableEmail2FA()" -->
				<button :disabled="countdownStarted" class="btn btn-dark c-btn-md btn-block" @click="sendOTP('email')">
					Send OTP Code
					<span v-if="remainingTime > 0">( {{ remainingTime }} s)</span>
				</button>
			</div>
			<div class="text-center">
				<input v-model="otp" :disabled="!countdownStarted" type="number" class="form-control"
					:class="failedAlert ? 'form-control is-invalid' : ''" minlength="6" maxlength="6" pattern="[0-9]{6}"
					:placeholder="enterOtpTrans" />
				<div v-if="failedAlert" class="has-error text-left font-weight-bold small" style="margin-top: 5px">
					{{ errorResponse }}
				</div>
			</div>

			<div class="mt-1">
				<div v-if="successAlert" class="alert alert-success alert-icon-left alert-arrow-left alert-dismissible mb-1"
					role="alert">
					<span class="alert-icon"><i class="las la-check text-success"></i></span>
					<p class="mb-0">{{ response }}</p>
				</div>
			</div>

			<template #modal-footer>
				<b-button v-if="emailAction === 'enable'" :disabled="otp.length !== 6" variant="dark" class="c-btn-md"
					@click="verify('email')">
					{{ verifyOtpTrans }}
				</b-button>
				<b-button v-if="emailAction === 'disable'" :disabled="otp.length !== 6" variant="dark" class="c-btn-md"
					@click="disableUser2FA(deviceId, 'email')">
					{{ verifyOtpTrans }} disable
				</b-button>

				<b-button v-if="emailAction === 'setPrimary'" :disabled="otp.length !== 6" variant="dark" class="c-btn-md"
					@click="setAsPrimary(deviceId, 'email')">
					{{ verifyOtpTrans }}
				</b-button>
			</template>
		</b-modal>
	</div>
</template>

<script>
    import axios from "axios";

    export default {
        props: {
            appImg: {
                type: String,
            },
            smsImg: {
                type: String,
            },
            emailImg: {
                type: String,
            },
            sectionTitle: {
                type: String,
            },
            primaryTrans: {
                type: String,
            },
            activeTrans: {
                type: String,
            },
            authAppDescription: {
                type: String,
            },
            authEmailDescription: {
                type: String,
            },
            authSmsDescription: {
                type: String,
            },
            disableTrans: {
                type: String,
            },
            enableTrans: {
                type: String,
            },
            setPrimaryTrans: {
                type: String,
            },
            verifyOtpTrans: {
                type: String,
            },
            enterOtpTrans: {
                type: String,
            },
            sendSmsPhoneTrans: {
                type: String,
            },
            sendOtpToEmailTrans: {
                type: String,
            },
            generateCodeTrans: {
                type: String,
            },
        },
        data() {
            return {
                appModal: false,
                smsModal: false,
                emailModal: false,

                appModalTitleMessage: "",
                smsModalTitleMessage: "",
                emailModalTitleMessage: "",

                appAction: "",
                smsAction: "",
                emailAction: "",

                enableOtpField: false,

                remainingTime: 0,
                countdownStarted: false,
                user: {},

                // ----------------

                availableData: {},
                currentData: [],
                successAlert: false,
                failedAlert: false,

                // device: null,
                otp: "",
                otpRequired: false,
                message: "",
                // type: "",

                qr_code_url: "",
                secret: "",

                // TAFModal: false,
                // funName: "",
                deviceId: "",
                // modalType: "",
                // regenerate: false,

                response: "",
                errorResponse: "",

                avTypeArray: [
                    {
                        id: 1,
                        type: "app",
                        name: "App 2FA",
                    },
                    {
                        id: 2,
                        type: "sms",
                        name: "SMS 2FA",
                    },
                    {
                        id: 3,
                        type: "email",
                        name: "Email 2FA",
                    },
                ],
                foundObject: {},
                modalTitleMessage: "",
            };
        },

        mounted() {
            this.fetchData();
        },

        methods: {
            fetchData() {
                axios
                    .get("/api/current-2fa-devices")
                    .then((response) => {
                        this.availableData = response.data.data.available;
                        this.currentData = response.data.data.current;
                        this.user = response.data.data.user;

                        this.mapData(this.availableData, this.currentData);
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            },

            loadModalHandler(item, action) {
                if (item.type === "app") {
                    this.appModalTitleMessage = "Please Scan QR code and enter OTP";
                    this.appAction = action;
                    this.appModal = true;
                    if (action === "enable") {
                        this.enableApp2FA();
                    } else if (action === "disable") {
                        this.appModalTitleMessage = "Please Enter the OTP from APP";
                    } else if (action === "setPrimary") {
                        this.appModalTitleMessage = "Please Enter the OTP from APP";
                    }
                } else if (item.type === "sms") {
                    this.smsModalTitleMessage = "Enable SMS 2FA";
                    this.smsAction = action;
                    this.smsModal = true;

                    if (action === "disable") {
                        this.smsModalTitleMessage = "Disable SMS 2FA";
                    } else if (action === "setPrimary") {
                        this.smsModalTitleMessage = "Set As a Primary Method";
                    }
                } else if (item.type === "email") {
                    this.emailModalTitleMessage = "Enable Email 2FA";
                    this.emailAction = action;
                    if (action === "disable") {
                        this.emailModalTitleMessage = "Please Enter the OTP";
                    } else if (action === "setPrimary") {
                        this.emailModalTitleMessage = "Set As a Primary Method";
                    }
                    this.emailModal = true;
                }

                this.deviceId = item.current.id;
                this.enableOtpField = false;
            },
            enableApp2FA() {
                console.log("enableApp2FA function");
                this.resetFields();
                axios
                    .post("/api/enable-2fa")
                    .then((response) => {
                        // this.resetFields();
                        this.qr_code_url = response.data.qr_code_url;
                        this.secret = response.data.secret;
                        this.fetchData();
                    })
                    .catch((error) => {
                        this.errorResponse = error.response.data.error;
                        this.failedAlert = true;
                        this.qr_code_url = error.response.data.data.qr_code_url;
                        this.secret = error.response.data.data.secret;
                    });
            },
            enableEmail2FA() {
                console.log("enableEmail2FA function");
                this.resetFields();
                this.smsModalTitleMessage = "Please Enter the OTP from Email";
                axios
                    .post("/api/enable-email-otp")
                    .then((response) => {
                        this.enableOtpField = true;
                        // this.resetFields();
                        this.fetchData();
                    })
                    .catch((error) => {
                        // this.device = error.data;
                        if (error.response.data.message) {
                            this.errorResponse = error.response.data.message;
                        } else {
                            this.errorResponse = error.response.data.error;
                        }
                        this.failedAlert = true;
                    });
            },
            enableSms2FA() {
                console.log("enabling sms 2fa function");
                this.resetFields();
                this.smsModalTitleMessage = "Please Enter the OTP from SMS";
                axios
                    .post("/api/enable-sms-otp")
                    .then((response) => {
                        this.enableOtpField = true;
                        this.fetchData();
                    })
                    .catch((error) => {
                        // this.device = error.data;
                        if (error.response.data.message) {
                            this.errorResponse = error.response.data.message;
                        } else {
                            this.response = error.response.data.error;
                            this.errorResponse = error.response.data.error;
                        }
                        this.failedAlert = true;
                    });
            },
            sendOTP(method) {
                console.log("sendOTP function", method);
                axios
                    .post("/api/send-otp", { method: method })
                    .then(() => {
                        this.resetFields();
                        this.successAlert = true;
                        this.response = `OTP sent via ${method}`;
                        this.startCountdown(60);
                        this.otpRequired = true;
                        setTimeout(() => {
                            this.successAlert = false;
                            // this.response = ''
                        }, 6000);
                    })
                    .catch((error) => {
                        // this.response = error.response.data.error;
                        this.errorResponse = error.response.data.error;
                        this.failedAlert = true;
                    });
            },
            verify(type) {
                console.log("verify function", type);
                let url;
                switch (type) {
                    case "app":
                        url = "/api/verify-2fa";
                        break;
                    case "sms":
                        url = "/api/verify-sms-otp";
                        break;
                    case "email":
                        url = "/api/verify-email-otp";
                        break;
                    default:
                        this.message = "Invalid 2FA type";
                        return;
                }

                axios
                    .post(url, { otp: this.otp })
                    .then((response) => {
                        this.failedAlert = false;
                        this.successAlert = true;
                        this.response = response.data.message;
                        this.fetchData();

                        if (type === "app") {
                            setTimeout(() => {
                                this.appModal = false;
                            }, 1000);
                        } else if (type === "sms") {
                            setTimeout(() => {
                                this.smsModal = false;
                            }, 1000);
                        } else if (type === "email") {
                            setTimeout(() => {
                                this.emailModal = false;
                            }, 1000);
                        }

                        setTimeout(() => {
                            // this.resetFields();
                            this.successAlert = false;
                            this.response = "";
                            this.otp = "";
                        }, 1000);
                    })
                    .catch((error) => {
                        console.log("verify error", error);
                        this.failedAlert = true;
                        this.errorResponse = error.response.data.error;
                    });
            },
            disableUser2FA(deviceId, type) {
                console.log("disableUser2FA function", type);
                axios
                    .post("/api/disable-2fa", { device_id: deviceId, otp: this.otp })
                    .then((response) => {
                        this.failedAlert = false;
                        this.successAlert = true;
                        this.response = response.data.message;

                        setTimeout(() => {
                            this.resetFields();
                            let modalType = type + "Modal";
                            this[modalType] = false;
                        }, 1000);

                        this.fetchData();
                    })
                    .catch((error) => {
                        this.errorResponse = error.response.data.error;
                        this.failedAlert = true;
                    });
            },
            setAsPrimary(id, type) {
                console.log("setAsPrimary function", type);
                axios
                    .post("/api/update-2fa-device", {
                        device_id: id,
                        otp: this.otp,
                        is_primary: 1,
                    })
                    .then((response) => {
                        this.response = response.data.message;
                        this.successAlert = true;

                        setTimeout(() => {
                            this.resetFields();
                            let modalType = type + "Modal";
                            this[modalType] = false;
                        }, 1000);

                        this.fetchData();
                        this.otpRequired = true;
                    })
                    .catch((error) => {
                        this.errorResponse = error.response.data.error;
                        this.modalTitleMessage = null;
                        this.failedAlert = true;
                    });
            },
            resetFields() {
                this.failedAlert = false;
                this.successAlert = false;
                this.response = "";
                this.errorResponse = "";
                this.otp = "";
            },
            onModalHidden() {
                this.resetFields();
                this.remainingTime = 0;
                this.countdownStarted = false;
            },
            mapData(available, current) {
                available.forEach((item) => {
                    item.current = current.find((obj) => obj.type === item.type) || null;
                });
                console.log("available data", available);
            },
            startCountdown(s) {
                this.remainingTime = s;
                this.countdownStarted = true;
                const timerId = setInterval(() => {
                    if (this.remainingTime > 0) {
                        this.remainingTime--;
                    } else {
                        clearInterval(timerId);
                        this.countdownStarted = false;
                    }
                }, 1000);
            },
        },
    };
</script>

<style>
    .active-point {
        width: 10px;
        height: 10px;
        background: #3acf3a;
        border-radius: 100%;
    }

    .dark-point {
        width: 10px;
        height: 10px;
        background: #353640;
        border-radius: 100%;
    }

    @keyframes flash {
        0% {
            background-color: #b9b9b9;
        }

        20% {
            background-color: #5f5f5f;
        }

        20% {
            background-color: #4d4d4d;
        }

        60% {
            background-color: #2e2e2e;
        }

        100% {
            background-color: #bbbaba;
        }
    }

    .flash {
        animation: flash 1s infinite;
        width: 10px;
        height: 10px;
        border-radius: 100%;
    }

    .disable-point {
        width: 10px;
        height: 10px;
        background: #dbdada;
        border-radius: 100%;
    }

    .hand-cursor {
        cursor: pointer;
    }
</style>
