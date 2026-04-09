<script setup>
import { ref } from "vue";
import axios from "axios";
import { useRouter } from "vue-router";

const title = ref("");
const content = ref("");
const excerpt = ref("");
const status = ref("draft");

const router = useRouter();

const image = ref(null);
const handleImage = (e) => {
  image.value = e.target.files[0];
};

const save = async () => {
  const formData = new FormData();
  formData.append("title", title.value);
  formData.append("content", content.value);
  formData.append("excerpt", excerpt.value);
  formData.append("status", status.value);
  formData.append("image", image.value);
  await axios.post("http://127.0.0.1:8000/api/articles", formData, {
    headers: {
      Authorization: "Bearer " + localStorage.getItem("token"),
      "Content-Type": "multipart/form-data",
    },
  });
  router.push("/admin/dashboard");
};
</script>

<template>
  <div class="container mt-4">
    <h3>Tambah Artikel</h3>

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
    <input type="file" @change="handleImage" class="form-control mb-2" />

    <button @click="save" class="btn btn-primary">Simpan</button>
  </div>
</template>
