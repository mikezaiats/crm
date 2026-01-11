/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require("./bootstrap");

window.Vue = require("vue").default;
import { BootstrapVue, IconsPlugin } from "bootstrap-vue";

import "bootstrap-vue/dist/bootstrap-vue.css";
Vue.use(BootstrapVue);

Vue.component(
    "clock-component",
    require("./components/ClockComponent.vue").default
);
Vue.component(
    "market-analysis",
    require("./components/MarketAnalysis.vue").default
);
Vue.component("Loading", require("./components/Loading.vue").default);
Vue.component(
    "organization-chart-viewer",
    require("./components/OrganizationChartViewer.vue").default
);
Vue.component(
    "two-factor-authentication",
    require("./components/TwoFactorAuthentication.vue").default
);
Vue.component(
    "deposits-withdrawals-dashboard",
    require("./components/DepositsWithdrawalsDashboard.vue").default
);

import VueScrollableTabs from "vue-scrollable-tabs";

Vue.use(VueScrollableTabs);

Vue.filter(
    "money",
    function (value, suffix = "", decimal = 0, currency = "USD") {
        let divideBy = 1;
        if (typeof value === "number") {
            // Append the B, M, or K suffix as needed without changing the actual value
            if (suffix.toLowerCase() === "b") {
                suffix = "B";
                divideBy = 1e9;
            } else if (suffix.toLowerCase() === "m") {
                suffix = "M";
                divideBy = 1e6;
            } else if (suffix.toLowerCase() === "k") {
                suffix = "K";
                divideBy = 1e3;
            }

            return (
                (value / divideBy).toLocaleString("en-US", {
                    style: "currency",
                    currency,
                    minimumFractionDigits: decimal, // Replace 2 with the desired number of decimal places
                    maximumFractionDigits: decimal, // Replace 2 with the desired number of decimal places
                }) + suffix
            );
        } else {
            return value;
        }
    }
);

const app = new Vue({
    el: ".app",
});
