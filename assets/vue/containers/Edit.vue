<template>
  <div class="container mt-5 mb-5">

    <!-- alert -->
    <AlertComponent :message="alertMessage" :type="alertType" v-model:show="alertShow"/>

    <div class="row gap-3">
      <div class="col-md-8 m-auto" v-if="pdfLink === ''">
        <h4 class="mb-3">{{ title }}</h4>

        <!--form-->
        <div v-if="isForm" class="card">
          <div class="card-body">

            <form-component
                ref="form"
                v-bind:fields="fields"
                :handleOnBlur="handleOnBlur"
                :handleSubmit="handleSubmit"
            ></form-component>

          </div>
        </div>
      </div>

      <!-- iframe pdf -->
      <IframeComponent :pdfUrls="pdfUrls" :pdfLink="pdfLink" :sendUrl="sendUrl" :handleOnClick="handleSendOrReject"/>

    </div>
  </div>
</template>

<script>
import {mapActions} from "vuex";
import axios from '../utils/axios';
import {FDOC, VERSION} from "../constants/routes";

import AlertComponent from "../components/AlertComponent";
import FormComponent from "../components/FormComponent";

import FroalaEditor from 'froala-editor';
import 'froala-editor/css/froala_editor.pkgd.min.css';
import IframeComponent from "../components/IframeComponent";

export default {
  name: 'Edit',
  components: {
    AlertComponent,
    FormComponent,
    IframeComponent
  },
  data() {
    return {
      title: '',
      fields: [],
      sendUrl: '',
      isForm: false,
      actionUrl: '',
      pdfUrls: [],
      pdfLink: '',
      alertMessage: '',
      alertType: false,
      alertShow: false,
    };
  },

  watch: {
    pdfUrls(newUrls) {},
  },

  mounted() {
    this.fetchData().then(() => {
      this.initFroalaEditors()
    });
  },

  methods: {
    ...mapActions('auth', ['login', 'setIsAdmin']),

    handleOnBlur(event) {
      const inputElement = event.target;
      const dataAddress = inputElement.dataset?.address ?? false;

      if (dataAddress) {

        const addressInput = document.getElementById(dataAddress);
        if (addressInput) {
          this.getDaDataAddress(addressInput, inputElement)
        }
      }
    },

    handleInput() {
      this.$data.cadastrBlurred = false;
    },

    initFroalaEditors() {
      this.fields.forEach(field => {
        if (field.attr?.hasOwnProperty('data-froala')) {
          this.registerFroalaEditor(field.id);
        }
      });
    },

    registerFroalaEditor(id) {
      const textarea = document.getElementById(id);
      let constants = textarea.dataset.constants;

      const editor = new FroalaEditor(textarea, {
        height: 500,
        toolbarButtons: [
          'undo', 'redo', 'bold', 'italic', 'underline', 'strikeThrough',
          'fontSize', 'align', 'formatOL', 'formatUL', 'outdent', 'indent',
          'moreParagraph', 'insertTable', 'fullscreen', 'html', 'insertTemplate'
        ],
      });

      if (constants) {
        constants = Object.entries(JSON.parse(constants));

        FroalaEditor.DefineIcon('insertTemplate', {NAME: 'list', SVG_KEY: 'add'});
        FroalaEditor.RegisterCommand('insertTemplate', {
          title: 'Переменные',
          type: 'dropdown',
          options: constants.reduce((acc, [key, value]) => {
            acc[key] = value;
            return acc;
          }, {}),
          callback: function (cmd, val) {
            editor.html.insert(`__${val}__`);
          },
        });
      }
    },

    async fetchData() {

      try {
        const response = await axios.get(VERSION + this.$route.fullPath);

        const {
          fields,
          status,
          title,
          actionUrl,
          sendUrl,
          pdfUrls = [],
          pdfLink = '',
        } = response.data;

        if (status) {
          this.isForm = true;
          this.title = title;
          this.fields = fields;
          this.actionUrl = actionUrl;
          this.pdfUrls = pdfUrls;
          this.pdfLink = pdfLink;
          this.sendUrl = sendUrl;
        }

        if (actionUrl && actionUrl !== this.$route.fullPath) {
          this.$router.push({path: actionUrl.replace(VERSION, '')});
        }

      } catch (error) {
        console.error('Error fetching:', error);
      }

    },

    async handleSubmit() {
      try {
        const formData = new FormData(this.$refs.form.$el);

        const response = await axios.post(VERSION + this.$route.fullPath, formData)

        const {
          fields,
          status,
          message,
          actionUrl,
          title,
          pdfUrls = [],
          sendUrl,
          _token = '',
          isAdmin = false,
        } = response.data;

        this.title = title;
        this.fields = fields;
        this.alertType = status;
        this.alertMessage = message;
        this.pdfUrls = pdfUrls;
        this.sendUrl = sendUrl;

        if (_token !== '') {
          this.$router.push({path: FDOC});
          this.login(_token)
          this.setIsAdmin(isAdmin)
        }

        if (actionUrl !== this.actionUrl) {
          this.$router.push({path: actionUrl.replace(VERSION, '')});
        }

      } catch (error) {
        console.error('Error submitting:', error);
      }

      this.alertShow = true;
    },

    async handleSendOrReject(url) {

      try {
        const response = await axios.post(url)
        const {status, message} = response.data;

        this.alertType = status;
        this.alertMessage = message;
        this.alertShow = true;

      } catch (error) {
        console.error('Sending error:', error);
      }
    },

    async getDaDataAddress(addressInput, cadastrInput) {

      const value = cadastrInput.value;
      const url = cadastrInput.dataset?.url;
      const colonCount = (value.match(/:/g) || []).length;

      cadastrInput.addEventListener('input', this.handleInput)

      if (this.$data.cadastrBlurred || colonCount !== 3 || value.length < 12) {
        return;
      }

      try {
        const response = await axios.get(url, {params: {cadastr: value}});
        const {status, address} = response.data;
        if (status) addressInput.value = address;

      } catch (error) {
        console.error('Error daData:', error);
      }
      this.$data.cadastrBlurred = true;
    },
  },
};
</script>
