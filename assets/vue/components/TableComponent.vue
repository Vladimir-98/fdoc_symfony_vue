<template>
  <div class="row">

    <!-- table -->
    <table class="table" v-if="items.length > 0">

      <!-- thead -->
      <thead>
      <tr>
        <th
            v-for="column in columns"
            :key="column.key"
            :width="column.width"
            v-html="column.label"
        ></th>
      </tr>
      </thead>

      <!-- tbody -->
      <tbody>
      <tr v-for="item in items" :key="item.id">
        <td v-for="column in columns" :key="column.key">

          <template v-if="column.key === 'edit'">
            <router-link :to="getUrlEdit(item[column.key])">
              <i class="bi bi-pencil"></i>
            </router-link>
          </template>

          <template v-else>
            <span v-html="item[column.key]"></span>
          </template>

        </td>
      </tr>
      </tbody>
    </table>

    <!-- pagination -->
    <div v-if="pages.length > 1" class="pagination">
          <span
              v-for="page in pages"
              :key="page"
              @click="handleOnClickPage(page)"
              :class="{ active: page === currentPage }"
              class="page-number"
          >
            {{ page }}
          </span>
    </div>
  </div>
</template>

<script>

import {VERSION} from "../constants/routes";

export default {
  name: 'TableComponent',

  props: {
    items: {
      type: Array,
      default: [],
    },
    total: {
      type: Number,
      default: 0,
    },
    currentPage: {
      type: Number,
      default: 1,
    },
    limit: {
      type: Number,
      default: 10,
    },
    columns: {
      type: Array,
      default: [],
    },
    handleOnClickPage: {
      type: Function,
      default: () => {
      }
    }
  },

  computed: {
    pages() {
      const pages = [];

      const totalPages = Math.ceil(this.total / this.limit);

      for (let i = 1; i <= totalPages; i++) {
        pages.push(i);
      }
      return pages;
    },
  },

  methods: {
    getUrlEdit(url) {
      return url.replace(VERSION, '')
    }
  }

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

