<template>
  <div>
    <scroll-tab
      ref="scrollTab"
      class="tabs mb-1"
      @getActiveTab="handleTabChange"
    >
      <tab-item
        v-for="(item, index) in tabs"
        :key="index"
        :index="index"
        :data="{ item, index }"
      >
        <div class="tab" :class="{ active: item.tab === currentTab }">
          {{ item.name }}
        </div>
      </tab-item>
    </scroll-tab>

    <component
      :trans="translations"
      :is="currentTabObject.component"
      v-bind="currentTabObject.props"
    />
  </div>
</template>

<script>
import Calculator from "./MarketAnalysis/Calculator.vue";
import EconomicsCalendar from "./MarketAnalysis/EconomicsCalendar.vue";
import TechnicalViews from "./MarketAnalysis/TechnicalViews.vue";
import AlphaGenerator from "./MarketAnalysis/AlphaGenerator.vue";
import axios from "axios";

export default {
  name: "MarketAnalysis",
  props: {
    pageTitle: { type: String, required: true },
    summary: String,
    technicalIndicators: String,
    indicatorsAction: String,
    indicatorsName: String,
    min: String,
    mins: String,
    hour: String,
    hours: String,
    marketDay: String,
    marketWeek: String,
    marketMonth: String,
    isDark: { type: Number, default: 0 },
    locale: { type: String, default: "en" },
    heatmapIngotStocks: { type: String, default: null },
    calculator: { type: String, default: null },
    dynamicCalculatorTitle: { type: String, default: null },
    isJSC: { type: Number, default: 0 },
    isGlobal: { type: Number, default: false },
    translations: { type: Object, default: null },
    TechnicalViewsTitle: { type: String, default: null },
    EconomicCalendarTitle: { type: String, default: null },
    EconomicCalendarUrlParam: { type: String, default: null },
    TechnicalViewsUrlParam: { type: String, default: null },
    alphaImg: { type: String, default: null },
    hasDeposited: { type: Boolean, default: false },
    alphaGenerationManual: { type: String, default: null },
  },
  components: {
    TechnicalViews,
    EconomicsCalendar,
    Calculator,
    AlphaGenerator,
  },
  data() {
    return {
      currentTab: null,
      regeneratedTechnicalViewsUrl: null,
      regeneratedEconomicCalendarUrl: null,
    };
  },
  computed: {
    technicalViewsURL() {
      return `${
        this.regeneratedTechnicalViewsUrl
          ? this.regeneratedTechnicalViewsUrl
          : this.TechnicalViewsUrlParam
      }&lang=${this.locale}`;
    },
    economicCalendarURL() {
      return `${
        this.regeneratedEconomicCalendarUrl
          ? this.regeneratedEconomicCalendarUrl
          : this.EconomicCalendarUrlParam
      }&lang=${this.locale}`;
    },
    tabs() {
      return [
        {
          tab: "technical_views",
          name: this.TechnicalViewsTitle,
          component: "TechnicalViews",
          active: !!this.TechnicalViewsUrlParam,
          props: {
            url: this.technicalViewsURL,
          },
        },
        {
          tab: "economic_calendar",
          name: this.EconomicCalendarTitle,
          component: "EconomicsCalendar",
          active: true,
          props: {
            url: this.economicCalendarURL,
          },
        },
        {
          tab: "calculator",
          name: this.calculator,
          component: "Calculator",
          active: true,
          props: {
            isJSC: this.isJSC,
            dynamicCalculatorTitle: this.dynamicCalculatorTitle,
          },
        },
        {
          name: this.translations.alphaTitle,
          component: "AlphaGenerator",
          active: true,
          props: {
            alphaImg: this.alphaImg,
            translations: this.translations,
            hasDeposited: this.hasDeposited,
            alphaGenerationManual: this.alphaGenerationManual,
          },
        },
      ];
    },
    activeTabs() {
      return this.tabs.filter((tab) => tab.active);
    },
    currentTabObject() {
      return this.activeTabs.find((tab) => tab.tab === this.currentTab);
    },
  },
  methods: {
    handleTabChange(tab) {
      this.currentTab = tab.item.tab;
      window.location.hash = tab.item.tab;
    },
    regenerateUrls() {
      this.regeneratedTechnicalViewsUrl = this.regenerateUrlByPage(
        "av_ideas"
      ).then((url) => {
        this.regeneratedTechnicalViewsUrl = url;
      });
      this.regeneratedEconomicCalendarUrl = this.regenerateUrlByPage(
        "economic_calendar"
      ).then((url) => {
        this.regeneratedEconomicCalendarUrl = url;
      });
    },
    regenerateUrlByPage(page) {
      return axios
        .get("/api/generate-trading-central-url", {
          params: {
            is_dark: this.isDark ? true : undefined,
            page: `${page}`,
          },
          withCredentials: true,
        })
        .then((resp) => {
          console.log("🚀 ~ resp:", resp);
          return resp.data.url;
        });
    },
  },
  created() {
    const hash = window.location.hash.replace("#", "");
    let matchingTab = null;

    if (hash) {
      matchingTab = this.activeTabs.find((tab) => tab.component === hash);
    }

    // Fallback to first active tab if still no match
    this.currentTab = this.activeTabs[0].tab;
  },
  mounted() {
    // add watcher for th body if it has class dark or not when classes changes
    const body = document.body;

    const observer = new MutationObserver((el) => {
      const newIsDark = body.classList.contains("dark-layout") ? 1 : 0;

      // Only proceed if the dark mode state actually changed
      if (this.isDark !== newIsDark) {
        this.isDark = newIsDark;
        this.regenerateUrls();
      }
    });

    observer.observe(body, { attributes: true });

    // Clean up the observer when the component is destroyed
    this.$once("hook:beforeDestroy", () => {
      observer.disconnect();
    });
  },
};
</script>

<style scoped>
.tabs .tab.active {
  background-color: #bd1c80 !important;
}

.tabs .vst-tabItem {
  flex-shrink: 0;
}
</style>
