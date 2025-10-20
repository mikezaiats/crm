<template>
  <div>
    <scroll-tab ref="scrollTab" class="tabs mb-1" @getActiveTab="handleTabChange">
      <tab-item v-for="(item, index) in activeTabs" :key="index" :index="index" :data="{ item, index }">
        <div class="tab" :class="{ active: item.name === currentTab.name }">
          {{ item.name }}
        </div>
      </tab-item>
    </scroll-tab>

    <component :trans="translations" :is="currentTab.component" v-bind="currentTab.props" />
  </div>
</template>

<script>
import Calculator from "./MarketAnalysis/Calculator.vue";
import EconomicsCalendar from "./MarketAnalysis/EconomicsCalendar.vue";
import TechnicalViews from "./MarketAnalysis/TechnicalViews.vue";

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
  },
  components: {
    TechnicalViews,
    EconomicsCalendar,
    Calculator,
  },
  data() {
    return {
      currentTab: {},
    };
  },
  computed: {
    tabs() {
      const economicCalendarURL = `${this.EconomicCalendarUrlParam}&${this.isDark ? "theme=dark" : ""}&lang=${this.locale}`;

      const technicalViewsURL = `${this.TechnicalViewsUrlParam}&lang=${this.locale}`;
      console.log("🚀 ~ tabs ~ technicalViewsURL:", technicalViewsURL)

      return [
        {
          name: this.TechnicalViewsTitle,
          component: "TechnicalViews",
          active: !!this.TechnicalViewsUrlParam,
          props: {
            url: technicalViewsURL,
          },
        },
        {
          name: this.EconomicCalendarTitle,
          component: "EconomicsCalendar",
          active: true,
          props: {
            url: economicCalendarURL,
          },
        },
        {
          name: this.calculator,
          component: "Calculator",
          active: true,
          props: {
            isJSC: this.isJSC,
            dynamicCalculatorTitle: this.dynamicCalculatorTitle,
          },
        },
      ];
    },
    activeTabs() {
      return this.tabs.filter((tab) => tab.active);
    },
  },
  methods: {
    handleTabChange(tab) {
      this.currentTab = tab.item;
      window.location.hash = tab.item.component;
    },
  },
  created() {
    const hash = window.location.hash.replace("#", "");
    let matchingTab = null;

    if (hash) {
      matchingTab = this.activeTabs.find((tab) => tab.component === hash);
    }   

    // Fallback to first active tab if still no match
    this.currentTab = this.activeTabs[0];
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
