import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(),

  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('../views/HomeView.vue'),
    },
    {
      path: '/about',
      name: 'about',
      component: () => import('../views/AboutView.vue'),
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('../views/LoginView.vue'),
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('../views/RegisterView.vue'),
    },

    // Dashboards selon les rôles
    {
      path: '/dashboard-etudiant',
      name: 'dashboard-etudiant',
      component: () => import('../views/DashboardEtudiant.vue'),
      meta: { requiresAuth: true, role: 'etudiant' }
    },
    {
      path: '/dashboard-responsable',
      name: 'dashboard-responsable',
      component: () => import('../views/DashboardResponsable.vue'),
      meta: { requiresAuth: true, role: 'responsable' }
    },

    // Routes pour les clubs
    {
      path: '/clubs',
      name: 'clubs-list',
      component: () => import('../views/ClubsList.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/clubs/create',
      name: 'clubs-create',
      component: () => import('../views/CreateClub.vue'),
      meta: { requiresAuth: true, role: 'responsable' }
    },
    {
      path: '/clubs/:id',
      name: 'club-detail',
      component: () => import('../views/ClubDetail.vue'),
      meta: { requiresAuth: true }
    },

    // Routes pour les événements
    {
      path: '/events',
      name: 'events-list',
      component: () => import('../views/EventsList.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/events/create',
      name: 'create-event',
      component: () => import('../views/CreateEvent.vue'),
      meta: { requiresAuth: true, role: 'responsable' }
    },
    {
      path: '/events/:id',
      name: 'event-detail',
      component: () => import('../views/EventDetail.vue'),
      meta: { requiresAuth: true }
    },
  ]
})

// Guard de navigation
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')
  const user = localStorage.getItem('user')
  const userRole = user ? JSON.parse(user).role : null

  // Vérifier si la route nécessite une authentification
  if (to.meta.requiresAuth && !token) {
    next('/login')
    return
  }

  // Vérifier le rôle si nécessaire
  if (to.meta.role && userRole !== to.meta.role) {
    // Rediriger vers le dashboard approprié
    if (userRole === 'etudiant') {
      next('/dashboard-etudiant')
    } else if (userRole === 'responsable') {
      next('/dashboard-responsable')
    } else {
      next('/login')
    }
    return
  }

  next()
})

export default router
