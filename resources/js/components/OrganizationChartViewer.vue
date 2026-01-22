<template>
  <div>
    <div class="card">
      <div class="card-header" v-if="tree.children.length">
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
            </li>
          </ul>
        </div>
      </div>

      <div class="card-content">
        <div class="card-body orgchart-wrapper">
          <organization-chart
            v-if="tree.children.length"
            :datasource="tree"
            :zoom="false"
            :pan="true"
            @node-click="clickedEvent"
          >
            <template slot-scope="{ nodeData }">
              <div :class="['title', nodeData.is_disabled ? 'node-disabled' : '']">
                <span>
                  {{ getFullName(nodeData.child_application.main_user) }}
                  <br />
                  {{ "INGOT-" + nodeData.child_application.id }}
                </span>
              </div>
            </template>
          </organization-chart>
          <div v-else>
            <i class="las la-exclamation-circle"></i>
            <span class="text-center">{{ noSubordinatesTranslate }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import OrganizationChart from "vue-organization-chart";
import "vue-organization-chart/dist/orgchart.css";

export default {
  name: "OrganizationChartViewer",
  components: {
    OrganizationChart,
  },
  props: {
    value: {
      type: [Object],
      default: null,
    },
    noSubordinatesTranslate: {
      type: String,
      default: null,
    },
  },
  computed: {
    tree() {
      return this.value;
    },
  },
  methods: {
    clickedEvent(data) {
      const appId = data.child_application.id;
      window.location.href = `/manage-applications/${appId}`;
    },
    getFullName(mainUser) {
      return mainUser.first_name + " " + mainUser.last_name;
    },
  },
};
</script>

<style>
.orgchart {
  background: none !important;
}

.orgchart .node .title {
  background-color: #bd1c80;
  height: auto !important;
  padding: 5px !important;
  white-space: initial !important;
  border-radius: 4px
}

.orgchart .node:hover {
  cursor: pointer;
}

.orgchart-container {
  height: auto !important;
  width: 100% !important;
  min-height: 85vh;
  border: 0;
}

.node-disabled {
  background-color: #cccccc !important;
  color: #888 !important;
  pointer-events: none;
  opacity: 0.6;
}
.orgchart .line,
.orgchart .downLine,
.orgchart .topLine,
.orgchart .leftLine,
.orgchart .rightLine {
  border-color: #bd1c80 !important;
}
.orgchart .lines .downLine {
  background-color: #bd1c80 !important;
}

.orgchart-wrapper {
  width: 100%;
  overflow-x: auto;
  display: flex;
  justify-content: center;
}
</style>
