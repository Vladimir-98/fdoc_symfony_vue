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

            <FormComponent
                ref="form"
                v-bind:fields="fields"
                :handleOnBlur="handleOnBlur"
                :handleSubmit="handleSubmit"
            />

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
import {FDOC, FDOC_CONTRACT, FORM, VERSION} from "../constants/routes";

import AlertComponent from "../components/AlertComponent";
import FormComponent from "../components/FormComponent";

import FroalaEditor from 'froala-editor';
import 'froala-editor/css/froala_editor.pkgd.min.css';
import IframeComponent from "../components/IframeComponent";
import {setFormErrors, transformFormData, clearFormErrors} from "../utils/formUtils";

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
      pdfUrls: [],
      pdfLink: '',
      sendUrl: '',
      isForm: false,
      alertMessage: '',
      alertType: false,
      alertShow: false,
    };
  },

  props: {
    urlEdit: {
      type: [Boolean, String],
      default: false
    }
  },

  watch: {
    pdfUrls(newUrls) {
    },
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
        const response = await axios.get(VERSION + this.$route.fullPath + FORM);

        const {
          fields,
          status,
          title,
          sendUrl,
          pdfUrls = [],
          pdfLink = '',
        } = response.data;

        if (status) {
          this.isForm = true;
          this.title = title;
          this.fields = fields;
          this.pdfUrls = pdfUrls;
          this.pdfLink = pdfLink;
          this.sendUrl = sendUrl;
        }

      } catch (error) {
        console.error('Error fetching:', error);
      }
    },

    async handleSubmit() {
      clearFormErrors();
      const url = this.$route.fullPath;

      try {

        const response = await axios.post(VERSION + url, transformFormData(this.$refs.form.$el))
        const {
          id, status, message,
          token = '', isAdmin = false,
        } = response.data;

        // Redirect auth
        if (token !== '') {
          isAdmin ? this.$router.push({path: FDOC}) : this.$router.push({path: FDOC_CONTRACT});
          this.login(token)
          this.setIsAdmin(isAdmin)
        }

        // Redirect create or edit
        if (this.urlEdit) {
          const newUrl = this.urlEdit.replace(':id', id)
          if (id && url !== newUrl) {
            this.$router.push({path: newUrl});
          }
        }

        this.alertType = status;
        this.alertMessage = message;

      } catch (error) {
        this.alertType = error.response.data.status;
        this.alertMessage = error.response.data.message;

        if (error.response && error.response.status === 400 && error.response.data.errors) {
          setFormErrors(error.response.data.errors, this.$t);
        } else {
          console.error('Error:', error);
        }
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
