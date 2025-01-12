<template>

  <!-- download pdf.zip -->
  <div v-if="pdfLink" class="d-flex">
    <a class="btn btn-success d-inline-block"
       :href="pdfLink">{{ $t('Download archive') }}
    </a>
  </div>

  <!-- pdf -->
  <div class="col-md-10 m-auto" v-if="hasPdfUrls">
    <div class="card p-3 mt-3">
      <div class="d-flex gap-3 align-items-center justify-content-end">
        <button class="btn btn-success" @click="handleOnClick(sendUrl)">
          {{ $t('Send for signature') }}
        </button>
      </div>
      <iframe v-for="pdfUrl in pdfUrls" :key="pdfUrl" class="mt-3" :src="pdfUrl" width="100%" height="600px"></iframe>
    </div>
  </div>
</template>

<script>
export default {
  name: "IframeComponent",
  props: {
    handleOnClick: {
      type: Function,
      default: () => {}
    },
    pdfLink: {
      type: String,
      default: ''
    },
    sendUrl: {
      type: String,
      default: ''
    },
    pdfUrls: {
      type: Array,
      default: () => []
    }
  },
  computed: {
    hasPdfUrls() {
      return this.pdfUrls && this.pdfUrls.length > 0 && this.pdfLink === '';
    }
  }
}
</script>

<style scoped>
/* Ваши стили */
</style>
