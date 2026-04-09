<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const articles = ref([]);
const loading = ref(true);
const currentPage = ref(1);
const lastPage = ref(1);
const search = ref("");

const getArticles = async (page = 1) => {
  loading.value = true;
  try {
    const res = await axios.get(`http://127.0.0.1:8000/api/articles`, {
      params: {
        status: "published",
        page: page,
        search: search.value,
      },
    });

    articles.value = res.data.data;
    currentPage.value = res.data.current_page;
    lastPage.value = res.data.last_page;
  } catch (error) {
    console.log(error);
  } finally {
    loading.value = false;
  }
};

const handleSearch = () => {
  getArticles(1);
};

onMounted(() => {
  getArticles();
});
</script>

<template>
  <div class="container mt-4">
    <h1 class="mb-4 text-center">📰 Artikel Terbaru</h1>

    <!-- SEARCH -->
    <div class="mb-4">
      <input
        v-model="search"
        @keyup.enter="handleSearch"
        type="text"
        class="form-control"
        placeholder="Cari artikel..."
      />
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center">
      <p>Loading...</p>
    </div>

    <!-- List -->
    <div v-else class="row">
      <div class="col-md-4 mb-4" v-for="item in articles" :key="item.id">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <img
              :src="'http://127.0.0.1:8000/storage/' + item.image"
              class="img-thumbnail-custom"
              v-if="item.image"
            />
            <h5 class="card-title">{{ item.title }}</h5>
            <p class="card-text">
              {{ item.content ? item.content.substring(0, 20) + "..." : "" }}
            </p>
            <p class="card-text">{{ item.excerpt }}</p>
          </div>
          <div class="card-footer bg-white border-0">
            <router-link
              :to="'/article/' + item.slug"
              class="btn btn-primary w-100"
            >
              Baca Selengkapnya
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <!-- PAGINATION -->
    <div class="d-flex justify-content-center mt-4">
      <button
        class="btn btn-secondary me-2"
        :disabled="currentPage === 1"
        @click="getArticles(currentPage - 1)"
      >
        Prev
      </button>

      <span class="align-self-center">
        Halaman {{ currentPage }} dari {{ lastPage }}
      </span>

      <button
        class="btn btn-secondary ms-2"
        :disabled="currentPage === lastPage"
        @click="getArticles(currentPage + 1)"
      >
        Next
      </button>
    </div>
  </div>
</template>

<style scoped>
.img-thumbnail-custom {
  height: 300px;
  width: 100%;
  object-fit: cover;
  transition: 0.3s;
}

.card:hover .img-thumbnail-custom {
  transform: scale(1.05);
}
</style>
