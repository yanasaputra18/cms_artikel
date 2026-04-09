<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import { useRoute, useRouter } from "vue-router";

const route = useRoute();
const router = useRouter();

const title = ref("");
const content = ref("");
const excerpt = ref("");
const status = ref("draft");
const loading = ref(false);

// 🔍 Ambil data berdasarkan ID
const getDetail = async () => {
  try {
    const res = await axios.get(
      `http://127.0.0.1:8000/api/articles/id/${route.params.id}`,
    );

    title.value = res.data.title;
    content.value = res.data.content;
    excerpt.value = res.data.excerpt;
    status.value = res.data.status;
  } catch (error) {
    console.log(error);
    alert("Gagal ambil data!");
  }
};

// ✏️ UPDATE ARTIKEL (FIX DI SINI)
const update = async () => {
  loading.value = true;

  try {
    await axios.put(
      `http://127.0.0.1:8000/api/articles/${route.params.id}`, // ✅ TANPA /id
      {
        title: title.value,
        content: content.value,
        excerpt: excerpt.value,
        status: status.value,
      },
      {
        headers: {
          Authorization: "Bearer " + localStorage.getItem("token"),
        },
      },
    );

    alert("Berhasil di update! 🔥");
    router.push("/admin/dashboard");
  } catch (error) {
    console.log(error);
    alert("Gagal update!");
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  getDetail();
});
</script>

<template>
  <div class="container mt-4">
    <h3>Edit Artikel</h3>

    <input v-model="title" class="form-control mb-2" placeholder="Judul" />

    <textarea
      v-model="content"
      class="form-control mb-2"
      placeholder="Content"
    ></textarea>

    <input v-model="excerpt" class="form-control mb-2" placeholder="Excerpt" />

    <select v-model="status" class="form-control mb-3">
      <option value="draft">Draft</option>
      <option value="published">Published</option>
    </select>

    <button @click="update" class="btn btn-primary" :disabled="loading">
      {{ loading ? "Updating..." : "Update" }}
    </button>
  </div>
</template>
