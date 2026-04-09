<script setup>
import { ref } from "vue";
import axios from "axios";
import { useRouter } from "vue-router";

const email = ref("");
const password = ref("");
const router = useRouter();

const login = async () => {
  try {
    const res = await axios.post("http://127.0.0.1:8000/api/login", {
      email: email.value,
      password: password.value,
    });

    localStorage.setItem("token", res.data.token);

    router.push("/admin/dashboard");
  } catch (error) {
    alert("Login gagal");
  }
};
</script>

<template>
  <div class="container mt-5" style="max-width: 400px">
    <h3 class="mb-3 text-center">Login Admin</h3>

    <input v-model="email" class="form-control mb-2" placeholder="Email" />
    <input
      v-model="password"
      type="password"
      class="form-control mb-3"
      placeholder="Password"
    />

    <button @click="login" class="btn btn-primary w-100">Login</button>
  </div>
</template>
