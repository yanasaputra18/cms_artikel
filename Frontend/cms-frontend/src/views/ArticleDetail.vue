<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import { useRoute } from "vue-router";

const route = useRoute();
const article = ref(null);

const getDetail = async () => {
  const res = await axios.get(
    `http://127.0.0.1:8000/api/articles/${route.params.slug}`,
  );
  article.value = res.data;

  // SEO title
  document.title = article.value.title;
};

onMounted(() => {
  getDetail();
});
</script>

<template>
  <div class="container mt-4" v-if="article">
    <h1 class="mb-3">{{ article.title }}</h1>
    <hr />
    <p>{{ article.content }}</p>
  </div>
</template>
