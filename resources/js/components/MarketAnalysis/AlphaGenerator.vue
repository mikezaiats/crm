<template>
  <div class="my-3">
    <div class="row">
      <div class="col-md-6 order-2 order-lg-1">
        <h1>{{ translations.alphaTitleFull }}</h1>
        <div
          class="mt-2 mt-md-3 text-justify"
          v-html="translations.alphaDescription"
        ></div>
        <div
          class="mt-3 mt-md-3 text-justify"
          v-html="translations.alphaDisclaimer"
        ></div>

        <div class="mt-2 mt-md-3" v-if="hasDeposited">
          <a
            class="btn btn-dark mb-2"
            href="https://mt.tradingcentral.com/download"
          >
            {{ translations.download }}
          </a>
          <h6 class="small">
            {{ translations.downloadNoteLink }}
            <a
              class="border-dashed"
              :href="alphaGenerationManual"
              target="_blank"
            >
              {{ translations.clickingHereLink }}
            </a>
          </h6>
        </div>
        <div class="mt-2 mt-md-3" v-else>
          <h6 class="text-danger font-italic">
            {{ translations.alphaNotDepositMessage }}
          </h6>
        </div>
      </div>
      <div class="col-md-6 order-1 order-lg-2 align-content-center">
        <img class="img-fluid mb-2 mb-md-0" :src="alphaImg" />
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "AlphaGenerator",
  props: {
    translations: {
      type: Object,
      default: null,
    },
    alphaImg: {
      type: String,
    },
    hasDeposited: {
      type: Boolean,
      default: false,
    },
    alphaGenerationManual: {
      type: String,
      default: null,
    },
  },
};
</script>
