<template>
    <div>
        <div class="card app">
            <div class="card-content">
                <div class="card-body overflow-hidden">
                    <div class="float-left mb-0">
                        <h4 class="card-title font-weight-bold d-inline-block text-uppercase mb-1">
                            {{ time_title }}
                        </h4>

                        <!-- If same timezone, show only time + timezone (no title) -->
                        <template v-if="sameTimezone">
                            <p class="text-dark mb-0 h4">
                               {{ ip_time }}
                            </p>
                            <p class="small text-secondary mb-0">
                                {{ last_login_timezone }}
                            </p>
                        </template>

                        <!-- Otherwise show both blocks with titles -->
                        <template v-else>
                            <h6 class="mb-0">{{ last_login_tz_title }}</h6>
                            <p class="text-dark mb-0 h4">
                               {{ ip_time }}
                            </p>
                            <p class="small text-secondary mb-0">
                                {{ last_login_timezone }}
                            </p>

                            <h6 class="mb-0 mt-1">{{ reg_country_tz_title }}</h6>
                            <p class="text-dark mb-0 h4">
                               {{ country_time }}
                            </p>
                            <p class="small text-secondary mb-0">
                                {{ reg_country_timezone }}
                            </p>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ClockComponent",
    props: {
        last_login_timezone: { type: String, required: true },
        reg_country_timezone: { type: String, required: true },
        time_title: { type: String, required: true },
        last_login_tz_title: { type: String, required: true },
        reg_country_tz_title: { type: String, required: true },
    },
    data() {
        return {
            interval: null,
            ip_time: "--:--:--",
            country_time: "--:--:--"
        };
    },
    computed: {
        sameTimezone() {
            return this.last_login_timezone === this.reg_country_timezone;
        }
    },
    methods: {
        updateTime() {
            try {
                this.ip_time = new Intl.DateTimeFormat('en', {
                    hour: 'numeric',
                    minute: 'numeric',
                    second: 'numeric',
                    timeZone: this.last_login_timezone
                }).format(new Date());
                
                this.country_time = new Intl.DateTimeFormat('en', {
                    hour: 'numeric',
                    minute: 'numeric',
                    second: 'numeric',
                    timeZone: this.reg_country_timezone
                }).format(new Date());
            } catch (error) {
                console.error("Invalid Timezone:", this.last_login_timezone, error);
                this.ip_time = "Invalid Timezone";
                this.country_time = "Invalid Timezone";
            }
        }
    },
    created() {
        this.updateTime();
        this.interval = setInterval(this.updateTime, 1000);
    },
    beforeDestroy() { // change to beforeUnmount for Vue 3
        clearInterval(this.interval);
    }
};
</script>
