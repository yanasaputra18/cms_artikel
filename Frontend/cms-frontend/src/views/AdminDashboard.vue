<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const articles = ref([]);

const getArticles = async () => {
  const res = await axios.get("http://127.0.0.1:8000/api/articles");

  articles.value = res.data.data;
};

const deleteArticle = async (id) => {
  if (!confirm("Yakin hapus?")) return;

  await axios.delete(`http://127.0.0.1:8000/api/articles/${id}`, {
    headers: {
      Authorization: "Bearer " + localStorage.getItem("token"),
    },
  });

  getArticles();
};

onMounted(() => {
  getArticles();
});
</script>

<template>
  <div class="container mt-4">
    <h2>Admin Panel</h2>

    <router-link to="/admin/create" class="btn btn-success mb-3">
      + Tambah Artikel
    </router-link>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Judul</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="item in articles" :key="item.id">
          <td>{{ item.title }}</td>
          <td>{{ item.status }}</td>
          <td>
            <router-link
              :to="'/admin/edit/' + item.id"
              class="btn btn-warning btn-sm me-2"
            >
              Edit
            </router-link>

            <button
              @click="deleteArticle(item.id)"
              class="btn btn-danger btn-sm"
            >
              Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
