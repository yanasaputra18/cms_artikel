import { createRouter, createWebHistory } from "vue-router";

import ArticleList from "../views/ArticleList.vue";
import ArticleDetail from "../views/ArticleDetail.vue";

import AdminLogin from "../views/AdminLogin.vue";
import AdminDashboard from "../views/AdminDashboard.vue";
import AdminCreate from "../views/AdminCreate.vue";
import AdminEdit from "../views/AdminEdit.vue";

const routes = [
  { path: "/", component: ArticleList },
  { path: "/article/:slug", component: ArticleDetail },

  { path: "/admin", component: AdminLogin },

  {
    path: "/admin/dashboard",
    component: AdminDashboard,
    meta: { requiresAuth: true },
  },
  {
    path: "/admin/create",
    component: AdminCreate,
    meta: { requiresAuth: true },
  },
  {
    path: "/admin/edit/:id",
    component: AdminEdit,
    meta: { requiresAuth: true },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to) => {
  const token = localStorage.getItem("token");

  if (to.meta.requiresAuth && !token) {
    return "/admin";
  }

  if (to.path === "/admin" && token) {
    return "/admin/dashboard";
  }
});

export default router;
