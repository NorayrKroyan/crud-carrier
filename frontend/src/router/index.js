import { createRouter, createWebHistory } from 'vue-router'
import CarriersPage from '../pages/CarriersPage.vue'

const routes = [
    { path: '/', redirect: '/carriers' },
    { path: '/carriers', component: CarriersPage },
]

export default createRouter({
    history: createWebHistory(),
    routes,
})
