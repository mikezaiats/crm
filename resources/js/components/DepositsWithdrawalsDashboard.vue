<template>
  <div>
    <div class="card">
      <a data-action="collapse">
        <div class="card-header">
          <h4 class="card-title">{{ translations.search }}</h4>
          <div class="heading-elements">
            <ul class="list-inline mb-0">
              <li><i class="la la-plus"></i></li>
            </ul>
          </div>
        </div>
      </a>
      <div class="card-content collapse">
        <div class="card-body">
          <div>
            <div class="row mb-0">
              <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                <select
                  v-model="selectedCountries"
                  class="form-control selectpicker"
                  data-live-search="true"
                  :data-live-search-placeholder="translations.country"
                  data-actions-box="true"
                  data-max-options="15"
                  :title="translations.country"
                  multiple
                  @change="getCountries(selectedCountries)"
                >
                  <option
                    v-for="country in localCountries"
                    :key="country.id"
                    :value="country.id"
                  >
                    {{ country.name }}
                  </option>
                </select>
              </div>

              <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                <select
                  v-model="selectedEntities"
                  class="form-control selectpicker"
                  data-live-search="true"
                  :data-live-search-placeholder="translations.entity"
                  data-actions-box="true"
                  data-max-options="15"
                  :title="translations.entity"
                  multiple
                  @change="getEntities(selectedEntities)"
                >
                  <option
                    v-for="entity in localRegulationEntities"
                    :key="entity.id"
                    :value="entity.id"
                  >
                    {{ entity.name }}
                  </option>
                </select>
              </div>

              <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                <select
                  v-model="selectedAccountManagers"
                  class="form-control selectpicker"
                  data-live-search="true"
                  :data-live-search-placeholder="translations.accountManagers"
                  data-actions-box="true"
                  data-max-options="15"
                  :title="translations.accountManagers"
                  multiple
                  @change="getAccountManagers(selectedAccountManagers)"
                  ref="resetAccountManagers"
                >
                  <option
                    v-for="manager in localAccountManagers"
                    :key="manager.id"
                    :value="manager.id"
                  >
                    {{ manager.name }}
                  </option>
                </select>
              </div>

              <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                <select
                  v-model="selectedUsers"
                  class="form-control selectpicker search-users"
                  data-live-search="true"
                  :data-live-search-placeholder="translations.usersList"
                  data-actions-box="true"
                  data-max-options="15"
                  :title="translations.usersList"
                  multiple
                  ref="searchUsers"
                >
                  <option
                    v-for="user in usersData"
                    :key="user.id"
                    :value="user.id"
                  >
                    {{ user.name }}
                  </option>
                </select>
              </div>

              <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="from_date">
                      {{ translations.from }}
                    </span>
                  </div>
                  <input
                    v-model="from_date"
                    type="date"
                    class="form-control"
                    name="from_date"
                    aria-describedby="from_date"
                    @change="setFromDate(from_date)"
                  />
                </div>
              </div>

              <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="to_date">
                      {{ translations.to }}
                    </span>
                  </div>
                  <input
                    v-model="to_date"
                    type="date"
                    class="form-control"
                    name="to_date"
                    aria-describedby="to_date"
                    @change="setToDate(to_date)"
                  />
                </div>
              </div>
            </div>

            <div class="row mb-0 mt-2">
              <div class="col-xl-12 col-lg-12 col-md-12">
                <button
                  @click="filter()"
                  class="btn btn-md btn-outline-dark"
                  :disabled="loadingBtn"
                >
                  <i class="la la-search"></i>
                  {{ loadingBtn ? translations.loading : translations.search }}
                </button>

                <button
                  @click="reset()"
                  :disabled="loadingBtn"
                  type="button"
                  class="btn btn-outline-danger"
                >
                  <i class="la la-reply"></i>
                  {{ loadingBtn ? translations.loading : translations.reset }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row row-eq-height">
      <div class="col-md-4">
        <div class="card text-center stat-min-height">
          <div class="card-content">
            <div class="card-body charts active">
              <h1
                v-if="statData.total_deposits && !loading1"
                class="text-success font-weight-bold display-5"
              >
                {{ statData.total_deposits }}
              </h1>
              <i v-else class="las la-circle-notch la-spin la-3x mb-1"></i>
              <h5 class="text-success font-weight-bold mb-0">
                {{ translations.totalDeposits }}
              </h5>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center stat-min-height">
          <div class="card-content">
            <div class="card-body">
              <h1
                v-if="statData.total_withdrawals && !loading1"
                class="text-danger font-weight-bold display-5"
              >
                {{ statData.total_withdrawals }}
              </h1>
              <i v-else class="las la-circle-notch la-spin la-3x mb-1"></i>
              <h5 class="text-danger font-weight-bold mb-0">
                {{ translations.totalWithdrawals }}
              </h5>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div
          class="card text-center stat-min-height"
          style="background: #4f5154; border-radius: 6px"
        >
          <div class="card-content">
            <div class="card-body">
              <h1
                v-if="statData.net_deposits && !loading1"
                class="text-white font-weight-bold display-5"
              >
                {{ statData.net_deposits }}
              </h1>
              <i v-else class="las la-circle-notch la-spin la-3x mb-1"></i>
              <h5 class="text-white font-weight-bold mb-0">
                {{ translations.netDeposits }}
              </h5>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row row-eq-height">
      <div class="col-md-8">
        <div class="card card-min-height">
          <div class="card-header">
            <h4 class="card-title">
              {{ translations.depositsWithdrawalsMonthly }}
            </h4>
            <div class="heading-elements">
              <ul class="list-inline mb-0">
                <li>
                  <a data-action="expand">
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="expand"
                      class="las la-expand ml-05"
                    ></i>
                  </a>
                  <a
                    class="charts active px-0"
                    @click="transactionsPerMonth()"
                    data-canvas-id="login_log"
                    data-limit="14"
                  >
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="reload"
                      class="la la-redo-alt"
                    ></i>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <div class="card-content collapse show">
            <div class="card-body relative">
              <div
                v-if="
                  transactionsPerMonthData && transactionsPerMonthData.datasets
                "
              >
                <bar-chart
                  class="chart-container"
                  :data="transactionsPerMonthData"
                  :options="options"
                ></bar-chart>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-min-height">
          <div class="card-header">
            <h4 class="card-title">{{ translations.depositsWithdrawals }}</h4>
            <div class="heading-elements">
              <ul class="list-inline mb-0">
                <li>
                  <a
                    class="charts active px-0"
                    @click="transactionsPercentage()"
                    data-canvas-id="login_log"
                    data-limit="14"
                  >
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="reload"
                      class="la la-redo-alt"
                    ></i>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <div class="card-content collapse show">
            <div class="card-body">
              <div
                v-if="
                  transactionsPercentageData &&
                  transactionsPercentageData.datasets
                "
              >
                <!-- <i
                  v-if="loading3"
                  class="las la-circle-notch la-spin center la-4x mb-1"
                ></i> -->
                <doughnut-chart
                  class="chart-container"
                  :data="transactionsPercentageData"
                  :options="optionsDoughnut"
                ></doughnut-chart>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row row-eq-height">
      <div class="col-md-8">
        <div class="card card-min-height">
          <div class="card-header">
            <h4 class="card-title">
              {{ translations.netDepositsPerEntityMonthly }}
            </h4>
            <div class="heading-elements">
              <ul class="list-inline mb-0">
                <li>
                  <a data-action="expand">
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="expand"
                      class="las la-expand ml-05"
                    ></i>
                  </a>
                  <a
                    class="charts active px-0"
                    @click="netDepositPerEntityMonthly()"
                    data-canvas-id="login_log"
                    data-limit="14"
                  >
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="reload"
                      class="la la-redo-alt"
                    ></i>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <div class="card-content collapse show">
            <div class="card-body">
              <div
                v-if="
                  netDepositPerEntityMonthlyData &&
                  netDepositPerEntityMonthlyData.datasets
                "
              >
                <!-- <i
                  v-if="!loading4"
                  class="las la-circle-notch la-spin center la-4x mb-1"
                ></i> -->
                <bar-chart
                  class="chart-container"
                  :data="netDepositPerEntityMonthlyData"
                  :options="options"
                ></bar-chart>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-min-height">
          <div class="card-header">
            <h4 class="card-title">{{ translations.netDepositsPerEntity }}</h4>
            <div class="heading-elements">
              <ul class="list-inline mb-0">
                <li>
                  <a
                    class="charts active px-0"
                    @click="netDepositPerEntity()"
                    data-canvas-id="login_log"
                    data-limit="14"
                  >
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="reload"
                      class="la la-redo-alt"
                    ></i>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <div class="card-content collapse show">
            <div class="card-body">
              <div
                v-if="
                  netDepositPerEntityData && netDepositPerEntityData.datasets
                "
              >
                <!-- <i
                  v-if="!loading5"
                  class="las la-circle-notch la-spin center la-4x mb-1"
                ></i> -->
                <bar-chart
                  class="chart-container"
                  :data="netDepositPerEntityData"
                  :options="yOptionsHiddenLabel"
                ></bar-chart>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row row-eq-height">
      <div class="col-md-8">
        <div class="card card-min-height">
          <div class="card-header">
            <h4 class="card-title">
              {{ translations.depositsVsWithdrawalsPerClient }}
            </h4>
            <div class="heading-elements">
              <ul class="list-inline mb-0">
                <li>
                  <template v-if="accessClientsSummary">
                    <a :href="accessClientsSummary" target="_blank">
                      <i
                        data-placement="top"
                        data-title="tooltip"
                        :title="translations.showAllData"
                        class="las la-list-ul ml-05"
                      ></i>
                    </a>
                  </template>

                  <a data-action="expand">
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="expand"
                      class="las la-expand ml-05"
                    ></i>
                  </a>

                  <a
                    class="charts active px-0"
                    @click="transactionsPerClient()"
                    data-canvas-id="login_log"
                    data-limit="14"
                  >
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="reload"
                      class="la la-redo-alt"
                    ></i>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <div class="card-content collapse show">
            <div class="card-body">
              <div
                v-if="
                  transactionsPerClientData &&
                  transactionsPerClientData.datasets
                "
              >
                <bar-chart
                  class="chart-container"
                  :data="transactionsPerClientData"
                  :options="yOptions"
                ></bar-chart>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-min-height">
          <div class="card-header">
            <h4 class="card-title">
              {{ translations.netDepositsPerMonth }}
            </h4>
            <div class="heading-elements">
              <ul class="list-inline mb-0">
                <li>

                <a data-action="expand">
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="expand"
                      class="las la-expand ml-05"
                    ></i>
                  </a>
                  <a
                    class="charts active px-0"
                    @click="netDepositPerMonth()"
                    data-canvas-id="login_log"
                    data-limit="14"
                  >
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="reload"
                      class="la la-redo-alt"
                    ></i>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <div class="card-content collapse show">
            <div class="card-body">
              <div
                v-if="netDepositPerMonthData && netDepositPerMonthData.datasets"
              >
                <line-chart
                  class="chart-container"
                  :data="netDepositPerMonthData"
                  :options="optionsHiddenLabel"
                ></line-chart>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row row-eq-height">
      <div class="col-md-12">
        <div class="card card-min-height">
          <div class="card-header">
            <h4 class="card-title">
              {{ translations.depositsVsWithdrawalsPerAccountManager }}
            </h4>
            <div class="heading-elements">
              <ul class="list-inline mb-0">
                <li>
                  <template v-if="accessSalesSummary">
                    <a :href="accessSalesSummary" target="_blank">
                      <i
                        data-placement="top"
                        data-title="tooltip"
                        :title="translations.showAllData"
                        class="las la-list-ul ml-05"
                      ></i>
                    </a>
                  </template>

                  <a data-action="expand">
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="expand"
                      class="las la-expand ml-05"
                    ></i>
                  </a>
                  <a
                    class="charts active px-0"
                    @click="transactionsPerAccountManager()"
                    data-canvas-id="login_log"
                    data-limit="14"
                  >
                    <i
                      data-placement="top"
                      data-title="tooltip"
                      title="reload"
                      class="la la-redo-alt"
                    ></i>
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <div class="card-content collapse show">
            <div class="card-body">
              <div
                v-if="
                  transactionsPerAccountManagerData &&
                  transactionsPerAccountManagerData.datasets
                "
              >
                <bar-chart
                  class="chart-container"
                  :data="transactionsPerAccountManagerData"
                  :options="options"
                ></bar-chart>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { Bar } from "vue-chartjs";
import { Pie } from "vue-chartjs";
import { Doughnut } from "vue-chartjs";
import { Line } from "vue-chartjs";
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  ArcElement,
  PointElement,
  LineElement,
} from "chart.js";

ChartJS.register(
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  ArcElement,
  PointElement,
  LineElement
);

export default {
  name: "BarChartComponent",
  props: {
    countries: {
      type: Object,
      required: true,
      default: () => {},
    },
    regulationEntities: {
      type: Object,
      required: true,
      default: () => {},
    },
    accountManagers: {
      type: Object,
      required: true,
      default: () => {},
    },
    translations: {
      type: Object,
      default: () => {},
    },
    accessClientsSummary: {
      type: String,
      default: () => {},
    },
    accessSalesSummary: {
      type: String,
      default: () => {},
    },
  },
  components: {
    "bar-chart": Bar,
    "pie-chart": Pie,
    "doughnut-chart": Doughnut,
    "line-chart": Line,
  },
  data() {
    return {
      from_date: "",
      to_date: "",
      selectedCountries: [],
      selectedEntities: [],
      selectedAccountManagers: [],
      selectedUsers: [],
      usersData: [],

      searchQuery: "",

      loading1: false,
      loading2: false,
      loading3: false,
      loading4: false,
      loading5: false,
      loading6: false,
      loading7: false,
      loading8: false,

      statData: {},
      transactionsPerMonthData: {},
      netDepositPerEntityData: {},
      netDepositPerMonthData: {},
      transactionsPerClientData: {},
      transactionsPerAccountManagerData: {},
      yOptions: {
        responsive: true,
        indexAxis: "y",
      },
      yOptionsHiddenLabel: {
        responsive: true,
        indexAxis: "y",
        plugins: {
          legend: {
            display: false, // Hide the legend
          },
        },
      },

      transactionsPercentageData: {},
      netDepositPerEntityMonthlyData: {},
      localRegulationEntities: [],
      localCountries: [],
      localAccountManagers: [],

      options: {
        responsive: true,
        maintainAspectRatio: false,
        // indexAxis: "y", // This makes the bar chart horizontal
      },

      optionsHiddenLabel: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false, // Hide the legend
          },
        },
      },

      optionsDoughnut: {
        responsive: true,
        // parsing: {
        //   key: "number.value",
        // },
      },
    };
  },

  created() {
    this.getUsers();
    this.statsApi();
    this.transactionsPerMonth();
    this.transactionsPercentage();
    this.transactionsPerClient();
    this.netDepositPerEntity();
    this.netDepositPerEntityMonthly();
    this.netDepositPerMonth();
    this.transactionsPerAccountManager();
  },

  mounted() {
    // mapping countries && regulation entities
    this.localCountries = Object.keys(this.countries).map((key) => ({
      id: key,
      name: this.countries[key],
    }));

    this.localRegulationEntities = Object.keys(this.regulationEntities).map(
      (key) => ({
        id: key,
        name: this.regulationEntities[key],
      })
    );

    this.localAccountManagers = Object.keys(this.accountManagers).map(
      (key) => ({
        id: key,
        name: this.accountManagers[key],
      })
    );

    this.$nextTick(() => {
      const el = this.$refs.searchUsers;
      // Watch el when changed
      const observer = new MutationObserver((x) => {
        const self = this;

        function debounce(func, wait) {
          let timeout;
          return function (...args) {
            const context = this;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
          };
        }

        const debouncedGetUsers = debounce(function () {
          const name = $(self.$refs.searchUsers)
            .parent()
            .find(".bs-searchbox input")
            .val();
          self.getUsers(name);
        }, 300);

        $(self.$refs.searchUsers)
          .parent()
          .find(".bs-searchbox input")
          .on("input", debouncedGetUsers);
      });

      observer.observe(el, {
        attributes: true,
      });
    });
  },

  computed: {
    loadingBtn() {
      if (
        this.loading1 &&
        this.loading2 &&
        this.loading3 &&
        this.loading4 &&
        this.loading5 &&
        this.loading6 &&
        this.loading7 &&
        this.loading8
      ) {
        return true;
      } else {
        return false;
      }
    },
  },

  methods: {
    getUsers(name) {
      axios
        .get(name ? `/api/get-users?name=${name}` : "/api/get-users")
        .then((res) => {
          this.usersData = res.data;

          this.$nextTick(() => {
            $(".selectpicker").selectpicker("refresh");
          });
        });
    },

    statsApi() {
      this.loading1 = true;
      axios
        .get(
          `/api/summary-report/stats?from_date=${this.from_date}&to_date=${this.to_date}&regulation_entities=${this.selectedEntities}&countries=${this.selectedCountries}&managers=${this.selectedAccountManagers}&users=${this.selectedUsers}`
        )
        .then((res) => {
          this.loading1 = false;
          this.statData = res.data;
        });
    },

    transactionsPerMonth() {
      this.loading2 = true;
      axios
        .get(
          `/api/summary-report/transactions-per-month?from_date=${this.from_date}&to_date=${this.to_date}&regulation_entities=${this.selectedEntities}&countries=${this.selectedCountries}&managers=${this.selectedAccountManagers}&users=${this.selectedUsers}`
        )
        .then((res) => {
          this.loading2 = false;
          this.transactionsPerMonthData = res.data;
        });
    },

    transactionsPercentage() {
      this.loading3 = true;
      axios
        .get(
          `/api/summary-report/transactions-percentage?from_date=${this.from_date}&to_date=${this.to_date}&regulation_entities=${this.selectedEntities}&countries=${this.selectedCountries}&managers=${this.selectedAccountManagers}&users=${this.selectedUsers}`
        )
        .then((res) => {
          this.loading3 = false;
          this.transactionsPercentageData = res.data;
        });
    },

    netDepositPerEntityMonthly() {
      this.loading4 = true;
      axios
        .get(
          `/api/summary-report/net-deposit-per-entity-monthly?from_date=${this.from_date}&to_date=${this.to_date}&regulation_entities=${this.selectedEntities}&countries=${this.selectedCountries}&managers=${this.selectedAccountManagers}&users=${this.selectedUsers}`
        )
        .then((res) => {
          this.loading4 = false;
          this.netDepositPerEntityMonthlyData = res.data;
        });
    },

    netDepositPerEntity() {
      this.loading5 = true;
      axios
        .get(
          `/api/summary-report/net-deposit-per-entity?from_date=${this.from_date}&to_date=${this.to_date}&regulation_entities=${this.selectedEntities}&countries=${this.selectedCountries}&managers=${this.selectedAccountManagers}&users=${this.selectedUsers}`
        )
        .then((res) => {
          this.loading5 = false;
          this.netDepositPerEntityData = res.data;
        });
    },

    transactionsPerClient() {
      this.loading6 = true;
      axios
        .get(
          `/api/summary-report/transactions-per-client?from_date=${this.from_date}&to_date=${this.to_date}&regulation_entities=${this.selectedEntities}&countries=${this.selectedCountries}&managers=${this.selectedAccountManagers}&users=${this.selectedUsers}`
        )
        .then((res) => {
          this.loading6 = false;
          this.transactionsPerClientData = res.data;
        });
    },

    netDepositPerMonth() {
      this.loading7 = true;
      axios
        .get(
          `/api/summary-report/net-deposit-per-month?from_date=${this.from_date}&to_date=${this.to_date}&regulation_entities=${this.selectedEntities}&countries=${this.selectedCountries}&managers=${this.selectedAccountManagers}&users=${this.selectedUsers}`
        )
        .then((res) => {
          this.loading7 = false;
          this.netDepositPerMonthData = res.data;
        });
    },

    transactionsPerAccountManager() {
      this.loading8 = true;
      axios
        .get(
          `/api/summary-report/transactions-per-account-manager?from_date=${this.from_date}&to_date=${this.to_date}&regulation_entities=${this.selectedEntities}&countries=${this.selectedCountries}&managers=${this.selectedAccountManagers}&users=${this.selectedUsers}`
        )
        .then((res) => {
          this.loading8 = false;
          this.transactionsPerAccountManagerData = res.data;
        });
    },

    setFromDate(date) {
      this.from_date = date;
    },

    setToDate(date) {
      this.to_date = date;
    },

    getCountries(date) {
      date = date.map(String).join(",");
    },

    getEntities(date) {
      date = date.map(String).join(",");
    },

    getAccountManagers(date) {
      date = date.map(String).join(",");
    },

    filter() {
      this.statsApi();
      this.transactionsPerMonth();
      this.transactionsPercentage();
      this.netDepositPerEntityMonthly();
      this.netDepositPerEntity();
      this.netDepositPerMonth();
      this.transactionsPerClient();
      this.transactionsPerAccountManager();
    },
    reset() {
      this.from_date = "";
      this.to_date = "";
      this.selectedCountries = [];
      this.selectedEntities = [];
      this.selectedAccountManagers = [];
      this.selectedUsers = [];
      this.$nextTick(() => {
        $(".selectpicker").selectpicker("refresh");
      });

      this.statsApi();
      this.transactionsPerMonth();
      this.transactionsPercentage();
      this.netDepositPerEntityMonthly();
      this.netDepositPerEntity();
      this.netDepositPerMonth();
      this.transactionsPerClient();
      this.transactionsPerAccountManager();
    },
  },
};
</script>

<style scoped>
.display-5 {
  font-size: 3rem;
  font-weight: 400;
  line-height: 1.1;
}

.chart-container {
  position: relative;
  max-height: 450px !important;
  height: 450px;
  width: 600px;
}

.stat-min-height {
  min-height: 121px;
}

.la-spin.center {
  position: absolute;
  top: 50%;
  left: 50%;
}

@media screen and (min-width: 768px) {
  .card-min-height .card-body {
    min-height: 450px;
  }
}

.la-sync {
  display: inline-block;
  animation: spin 1.3s linear infinite;
  color: #9b9b9b;
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}
</style>
