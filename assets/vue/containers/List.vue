<template>
  <div class="container mt-5 mb-5">
    <div class="row">
      <div class="col-md-10 m-auto" v-if="isTable">
        <h4 class="mb-3" v-html="title"></h4>

        <!-- table -->
        <TableComponent
            v-bind:items="items"
            v-bind:total="total"
            v-bind:currentPage="currentPage"
            v-bind:limit="limit"
            v-bind:columns="columns"
            :handleOnClickPage="handleOnClickPage"
        />

        <!-- create button -->
        <div class="d-flex justify-content-start p-3">
          <router-link class="btn btn-success" :to="urlCreate">
            {{ $t('Add') }}
          </router-link>
        </div>

      </div>
    </div>
  </div>
</template>

<script>
import axios from '../utils/axios';

import TableComponent from "../components/TableComponent";

export default {
  name: 'List',
  components: {
    TableComponent
  },

  props: {
    urlCreate: {
      type: String,
      required: true,
    },
    urlApi: {
      type: String,
      required: true,
    },
  },

  data() {
    return {
      items: [],
      total: 0,
      currentPage: 1,
      limit: 10,
      columns: [],
      title: '',
      isTable: false
    };
  },

  mounted() {
    this.fetchData();
  },

  methods: {
    async fetchData() {
      try {
        const response = await axios.get(this.urlApi, {
          params: {
            page: this.currentPage,
            limit: this.limit
          }
        });

        const data = response.data;

        this.items = data?.items || [];
        this.total = data?.total || 0;
        this.columns = data?.columns || [];
        this.title = data?.title || '';
        this.isTable = true;

      } catch (error) {
        console.error('Ошибка загрузки данных:', error.response || error.message);
      }
    },

    handleOnClickPage(page) {
      this.currentPage = page;
      this.fetchData();
    },
  },
};
</script>

<style scoped lang="scss">

.table-box {
  width: 100%;
  overflow: auto;
}

.table {
  width: 100%;
  border-collapse: collapse;

  th, td {
    border: 1px solid #ddd;
    padding: 8px;
  }

  th {
    background-color: #f4f4f4;
    text-align: left;
  }

  .td__edit {
    color: #00bb00 !important;
    margin: auto !important;
  }
}

.pagination {
  margin-top: 1rem;
  display: flex;
  justify-content: flex-end;
  gap: 5px;
}

.page-number {
  padding: 0.1rem .52rem;
  border: 1px solid #ddd;
  background-color: #f9f9f9;
  cursor: pointer;
  border-radius: 50%;
  font-size: 14px;

  &.active {
    background-color: #007bff;
    color: white;
  }

  &:disabled {
    background-color: #e0e0e0;
    cursor: not-allowed;
  }
}

</style>

