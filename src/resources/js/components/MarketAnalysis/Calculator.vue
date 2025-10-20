<template>
  <div class="card">
    <div class="card-body">
      <div class="row">
        <div class="col col-12 col-md-6 border-md-end">
          <h3 class="mb-3">
            <b>{{ trans.dynamicLeverageTitle }}</b>
          </h3>
          <div>
            <button
              text
              color="secondary"
              class="mb-2 btn btn-xsm btn-dark"
              small
              @click="
                leverageFormData.symbols.push({
                  symbol: null,
                  volume: null,
                  price: null,
                })
              "
            >
              <i class="las la-plus"></i>
              {{ trans.newSymbol }}
            </button>
          </div>

          <div
            class="row"
            v-for="(field, i) in leverageFormData.symbols"
            :key="i"
          >
            <div class="col-12 col-md-5">
              <div class="form-group">
                <label>{{ trans.symbols }}</label>
                <select
                  class="form-control"
                  :key="i + 'symbol'"
                  v-model="field.symbol"
                  required
                >
                  <option
                    v-for="item in instrumentsData"
                    :key="item.symbol"
                    :value="item.symbol"
                  >
                    {{ item.symbol }}
                  </option>
                </select>
                <div
                  v-if="formErrors[i] && formErrors[i].symbol"
                  class="text-danger"
                >
                  <small
                    v-for="(error, index) in formErrors[i].symbol"
                    :key="index"
                  >
                    {{ error }}
                  </small>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-3">
              <div class="form-group">
                <label>{{ trans.volume }}</label>
                <input
                  :key="i + 'volume'"
                  v-model.number="field.volume"
                  class="form-control"
                  type="number"
                  min="1"
                  required
                />
                <div
                  v-if="formErrors[i] && formErrors[i].volume"
                  class="text-danger"
                >
                  <small
                    v-for="(error, index) in formErrors[i].volume"
                    :key="index"
                  >
                    {{ error }}
                  </small>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-3">
              <div class="form-group">
                <label>{{ trans.price }}</label>
                <input
                  :key="i + 'volume'"
                  v-model.number="field.price"
                  class="form-control"
                  type="number"
                  min="1"
                  required
                />
                <div
                  v-if="formErrors[i] && formErrors[i].price"
                  class="text-danger"
                >
                  <small
                    v-for="(error, index) in formErrors[i].price"
                    :key="index"
                  >
                    {{ error }}
                  </small>
                </div>
              </div>
            </div>

            <div
              class="col-12 col-md-1 align-content-center px-0 order-md-last order-first text-md-center text-end"
            >
              <button
                :disabled="leverageFormData.symbols.length <= 1"
                class="btn btn-outline mt-1 px-0 px-0"
                @click="leverageFormData.symbols.splice(i, 1)"
              >
                <i class="las text-danger la-2x la-trash-alt"></i>
              </button>
            </div>
          </div>

          <div class="row">
            <div class="col-md-8">
              <div v-if="errorMessage" class="alert alert-danger mt-1">
                {{ errorMessage }}
              </div>
            </div>
          </div>

          <div class="mt-2">
            <button
              :disabled="isLoader"
              class="btn btn-dark"
              @click="leverageCalculator()"
            >
              {{ trans.calculate }}
            </button>
          </div>
        </div>
        <div class="col col-md-6 col-12">
          <div class="d-flex align-items-center h-100">
            <div class="ml-md-4">
              <h3 class="mt-4 mb-3 mt-md-0">
                <b>{{ trans.result }}</b>
              </h3>

              <template v-if="leverageResult.categories">
                <div v-for="(value, key) in leverageResult" :key="key">
                  <div v-if="value && typeof value === 'object'" class="mb-2">
                    <ul class="px-1">
                      <div v-for="(value2, key2) in value" :key="key2">
                        <li>
                          <span class="font-weight-bold mr-1">{{ key2 }}:</span>
                          <span>{{ value2 }}</span>
                          <span>{{ trans.usd }}</span>
                        </li>
                      </div>
                    </ul>
                  </div>
                  <div v-if="key === 'total'">
                    <span class="font-weight-bold h5">{{ trans.total }} :</span>
                    <span class="h5">{{ value }} {{ trans.usd }}</span>
                  </div>
                </div>
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
export default {
  data() {
    return {
      // Dynamic Leverage Calculator
      leverageFormData: {
        symbols: [
          {
            symbol: null,
            volume: null,
            price: null,
          },
        ],
      },
      isLoader: false,
      instrumentsData: [],
      leverageResult: {
        categories: {},
      },

      formErrors: {},
      errorMessage: "",
    };
  },
  props: {
    dynamicCalculatorTitle: {
      type: String,
      default: null,
    },
    trans: {
      type: Object,
      default: null,
    },
  },
  computed: {
    baseUrl() {
      return $("meta[name=base-url]").attr("content");
    },
    symbols() {
      return this.calData.map((item) => {
        return item.symbol;
      });
    },
  },

  methods: {
    getInstrumentsWithCategories() {
      return axios
        .get(this.baseUrl + "/api/get-instruments-having-categories")
        .then((response) => {
          this.instrumentsData = response.data;
        });
    },

    leverageCalculator() {
      this.isLoader = true;
      axios
        .post(
          this.baseUrl + "/api/calculate-dynamic-leverage",
          this.leverageFormData
        )
        .then((resp) => {
          this.leverageResult = resp.data;
          this.formErrors = {};
          this.errorMessage = ""; // Clear global error message
        })
        .catch((error) => {
          if (error.response && error.response.data.errors) {
            const errors = error.response.data.errors;

            this.formErrors = {};

            for (let key in errors) {
              // (\w+): Matches the object name (e.g., symbols, type, field, etc.).
              // (\d+): Matches the index number (e.g., 0, 1, 2).
              // (\w+): Matches the field name (e.g., volume, type, etc.).
              const match = key.match(/(\w+)\.(\d+)\.(\w+)/);
              if (match) {
                const objectName = match[1]; // Get the object name (symbols, type, etc.)
                const index = match[2]; // Get the index (0, 1, 2, etc.)
                const field = match[3]; // Get the field (volume, type, etc.)

                // Initialize the formErrors array for that field if not already done
                if (!this.formErrors[index]) {
                  this.formErrors[index] = {};
                }
                // Add the error message to the corresponding index and field
                this.formErrors[index][field] = errors[key];
              }
            }
          } else if (error.response && error.response.data.message) {
            this.errorMessage = error.response.data.message; // For global errors
          } else {
          }
        })
        .finally(() => {
          this.isLoader = false;
        });
    },
  },
  mounted() {
    this.getInstrumentsWithCategories();
  },
};
</script>

<style>
/* Custom radio checked color */
@media (min-width: 1200px) {
  .result-row .form-group {
    width: 110px;
  }
}

.result-row,
.result-row input {
  text-align: center;
}

.btn-xsm {
  font-size: 13px;
}

.border-section {
  border: 1px solid #ebebeb;
  padding: 30px 0;
  border-radius: 6px;
}
</style>
