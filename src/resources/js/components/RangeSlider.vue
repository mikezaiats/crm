<template>
  <div class="">
    <div
      :id="'slider-' + _uid"
      :se-min="minThreshold"
      :se-step="step"
      :se-min-value="min"
      :se-max-value="max"
      :se-max="maxThreshold"
      class="slider"
    >
      <div
        class="slider-touch-left"
        @dragstart="showMinValue = true"
        @dragend="showMinValue = false"
      >
        <div class="slider-touch-left-value">{{ min }} {{ suffix }}</div>
        <span></span>
      </div>
      <div class="slider-touch-right">
        <div class="slider-touch-right-value">{{ max }} {{ suffix }}</div>
        <span></span>
      </div>
      <div class="slider-line">
        <span></span>
      </div>
    </div>
    <div class="d-flex justify-content-between">
      <b>{{ minThreshold }} {{ suffix }}</b>
      <b>{{ maxThreshold }} {{ suffix }}</b>
    </div>
  </div>
</template>

<script>
import { set } from "lodash";

var ZBRangeSlider = function (id) {
  var self = this;
  var startX = 0,
    x = 0;

  // retrieve touch button
  var slider = document.getElementById(id);
  var touchLeft = slider.querySelector(".slider-touch-left");
  var touchRight = slider.querySelector(".slider-touch-right");
  var lineSpan = slider.querySelector(".slider-line span");

  // get some properties
  var min = parseFloat(slider.getAttribute("se-min"));
  var max = parseFloat(slider.getAttribute("se-max"));

  // retrieve default values
  var defaultMinValue = min;
  if (slider.hasAttribute("se-min-value")) {
    defaultMinValue = parseFloat(slider.getAttribute("se-min-value"));
  }
  var defaultMaxValue = max;

  if (slider.hasAttribute("se-max-value")) {
    defaultMaxValue = parseFloat(slider.getAttribute("se-max-value"));
  }

  // check values are correct
  if (defaultMinValue < min) {
    defaultMinValue = min;
  }

  if (defaultMaxValue > max) {
    defaultMaxValue = max;
  }

  if (defaultMinValue > defaultMaxValue) {
    defaultMinValue = defaultMaxValue;
  }

  var step = 0.0;

  if (slider.getAttribute("se-step")) {
    step = Math.abs(parseFloat(slider.getAttribute("se-step")));
  }

  // normalize flag
  var normalizeFact = 26;

  self.slider = slider;
  self.reset = function () {
    touchLeft.style.left = "0px";
    touchRight.style.left = slider.offsetWidth - touchLeft.offsetWidth + "px";
    lineSpan.style.marginLeft = "0px";
    lineSpan.style.width = slider.offsetWidth - touchLeft.offsetWidth + "px";
    startX = 0;
    x = 0;
  };

  self.setMinValue = function (minValue) {
    var ratio = (minValue - min) / (max - min);
    touchLeft.style.left =
      Math.ceil(
        ratio * (slider.offsetWidth - (touchLeft.offsetWidth + normalizeFact))
      ) + "px";
    lineSpan.style.marginLeft = touchLeft.offsetLeft + "px";
    lineSpan.style.width = touchRight.offsetLeft - touchLeft.offsetLeft + "px";
    slider.setAttribute("se-min-value", minValue);
  };

  self.setMaxValue = function (maxValue) {
    var ratio = (maxValue - min) / (max - min);
    touchRight.style.left =
      Math.ceil(
        ratio * (slider.offsetWidth - (touchLeft.offsetWidth + normalizeFact)) +
          normalizeFact
      ) + "px";
    lineSpan.style.marginLeft = touchLeft.offsetLeft + "px";
    lineSpan.style.width = touchRight.offsetLeft - touchLeft.offsetLeft + "px";
    slider.setAttribute("se-max-value", maxValue);
  };

  // initial reset
  self.reset();

  // usefull values, min, max, normalize fact is the width of both touch buttons
  var maxX = slider.offsetWidth - touchRight.offsetWidth;
  var selectedTouch = null;
  var initialValue = lineSpan.offsetWidth - normalizeFact;

  // set defualt values
  self.setMinValue(defaultMinValue);
  self.setMaxValue(defaultMaxValue);

  // setup touch/click events
  function onStart(event) {
    // Prevent default dragging of selected content
    // event.preventDefault();
    var eventTouch = event;

    if (event.touches) {
      eventTouch = event.touches[0];
    }

    if (this === touchLeft) {
      x = touchLeft.offsetLeft;
      touchLeft.classList.add("moving");
    } else {
      x = touchRight.offsetLeft;
      touchRight.classList.add("moving");
    }

    startX = eventTouch.pageX - x;
    selectedTouch = this;
    document.addEventListener("mousemove", onMove);
    document.addEventListener("mouseup", onStop);
    document.addEventListener("touchmove", onMove);
    document.addEventListener("touchend", onStop);

    //add class
  }

  function onMove(event) {
    var eventTouch = event;

    if (event.touches) {
      eventTouch = event.touches[0];
    }

    x = eventTouch.pageX - startX;

    if (selectedTouch === touchLeft) {
      if (x > touchRight.offsetLeft - selectedTouch.offsetWidth + 10) {
        x = touchRight.offsetLeft - selectedTouch.offsetWidth + 10;
      } else if (x < 0) {
        x = 0;
      }

      selectedTouch.style.left = x + "px";
    } else if (selectedTouch === touchRight) {
      if (x < touchLeft.offsetLeft + touchLeft.offsetWidth - 10) {
        x = touchLeft.offsetLeft + touchLeft.offsetWidth - 10;
      } else if (x > maxX) {
        x = maxX;
      }
      selectedTouch.style.left = x + "px";
    }

    // update line span
    lineSpan.style.marginLeft = touchLeft.offsetLeft + "px";
    lineSpan.style.width = touchRight.offsetLeft - touchLeft.offsetLeft + "px";

    // write new value
    calculateValue();

    // call on change
    if (slider.getAttribute("on-change")) {
      var fn = new Function("min, max", slider.getAttribute("on-change"));
      fn(
        slider.getAttribute("se-min-value"),
        slider.getAttribute("se-max-value")
      );
    }

    if (self.onChange) {
      self.onChange(
        slider.getAttribute("se-min-value"),
        slider.getAttribute("se-max-value")
      );
    }
  }

  function onStop(event) {
    //remove class
    touchLeft.classList.remove("moving");
    touchRight.classList.remove("moving");

    document.removeEventListener("mousemove", onMove);
    document.removeEventListener("mouseup", onStop);
    document.removeEventListener("touchmove", onMove);
    document.removeEventListener("touchend", onStop);

    selectedTouch = null;

    // write new value
    calculateValue();

    // call did changed
    if (slider.getAttribute("did-changed")) {
      var fn = new Function("min, max", slider.getAttribute("did-changed"));
      fn(
        slider.getAttribute("se-min-value"),
        slider.getAttribute("se-max-value")
      );
    }

    if (self.didChanged) {
      self.didChanged(
        slider.getAttribute("se-min-value"),
        slider.getAttribute("se-max-value")
      );
    }
  }

  function calculateValue() {
    var newValue = (lineSpan.offsetWidth - normalizeFact) / initialValue;
    var minValue = lineSpan.offsetLeft / initialValue;
    var maxValue = minValue + newValue;

    var minValue = minValue * (max - min) + min;
    var maxValue = maxValue * (max - min) + min;

    if (step !== 0.0) {
      var multi = Math.floor(minValue / step);
      minValue = step * multi;

      multi = Math.floor(maxValue / step);
      maxValue = step * multi;
    }

    slider.setAttribute("se-min-value", minValue);
    slider.setAttribute("se-max-value", maxValue);
  }

  // link events
  touchLeft.addEventListener("mousedown", onStart);
  touchRight.addEventListener("mousedown", onStart);
  touchLeft.addEventListener("touchstart", onStart);
  touchRight.addEventListener("touchstart", onStart);

  self.destroy = function () {
    touchLeft.removeEventListener("mousedown", onStart);
    touchRight.removeEventListener("mousedown", onStart);
    touchLeft.removeEventListener("touchstart", onStart);
    touchRight.removeEventListener("touchstart", onStart);
  };
};

export default {
  props: {
    minThreshold: {
      type: Number,
      default: -100,
    },
    maxThreshold: {
      type: Number,
      default: 100,
    },
    step: {
      type: Number,
      default: 1,
    },
    min: {
      type: Number,
      required: true,
    },
    max: {
      type: Number,
      required: true,
    },
    suffix: {
      type: String,
      default: "",
    },
  },
  data: function () {
    return {
      instance: undefined,
      showMinValue: false,
    };
  },
  mounted() {
    this.$nextTick(() => {
      setTimeout(() => {
        this.createInstance();
      }, 500);
      new ResizeObserver(() => {
        this.createInstance();
      }).observe(this.$el);
    });
  },

  destroyed: function () {},
  methods: {
    updateValues: function (min, max) {
      this.$dispatch("update:min", min);
      this.$dispatch("update:max", max);
      this.$dispatch("change", { min: min, max: max });
    },
    createInstance: function () {
      if (this.instance !== undefined) {
        this.instance.destroy();
      }
      this.instance = new ZBRangeSlider("slider-" + this._uid);
      this.instance.onChange = (min, max) => this.updateValues(min, max);
    },
  },
};
</script>

<style>
.slider {
  display: block;
  position: relative;
  height: 36px;
  width: 100%;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  -o-user-select: none;
  user-select: none;
}

.slider .slider-touch-left,
.slider .slider-touch-right {
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  display: block;
  position: absolute;
  height: 24px;
  width: 24px;
  padding: 0;
  z-index: 2;
  top: 6px;
}

.slider .slider-touch-left span,
.slider .slider-touch-right span {
  display: block;
  width: 100%;
  height: 100%;
  background: #f0f0f0;
  border: 1px solid #a4a4a4;
  border-radius: 50%;
}

.slider .slider-touch-left .slider-touch-left-value,
.slider .slider-touch-right .slider-touch-right-value {
  display: none;
  background: #000;
  color: #fff;
  position: absolute;
  min-width: 35px;
  text-align: center;
  top: -24px;
  padding: 4px;
  border-radius: 4px;
  font-weight: 500;
  width: max-content;
}

.slider .slider-touch-left.moving .slider-touch-left-value,
.slider .slider-touch-right.moving .slider-touch-right-value {
  display: block;
}

.slider .slider-line {
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  position: absolute;
  width: calc(100% - 36px);
  left: 18px;
  top: 16px;
  height: 4px;
  border-radius: 4px;
  background: #f0f0f0;
  z-index: 0;
  overflow: hidden;
}

.slider .slider-line span {
  display: block;
  height: 100%;
  width: 0%;
  background: var(--primary);
}
</style>
