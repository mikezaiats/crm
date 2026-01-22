<template>
      <iframe
        width="100%"
        :src="url"
        height="100%"
        frameborder="0"
        allowFullScreen="true"
        class="iframe-height"
      ></iframe>
</template>

<script>
export default {
    props:{
        url: {
            type: String,
            required: true
        }
    }
}
</script>
<style>
  .iframe-height {
    min-height: 1000px;
  }

  @media only screen and (max-width: 576px) {
    .iframe-height {
      min-height: 800px;
    }
  }

</style>
