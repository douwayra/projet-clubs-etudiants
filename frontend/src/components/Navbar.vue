<template>
  <nav class="navbar">
    <div class="navbar-content">
      <router-link class="logo" to="/">🎓 Club De Co</router-link>
      <div class="nav-links">
        <router-link to="/" class="nav-link">Accueil</router-link>
        <router-link to="/clubs" class="nav-link">Clubs</router-link>
        <router-link to="/events" class="nav-link">Événements</router-link>
        
        <template v-if="isLoggedIn">
          <!-- Liens pour étudiants -->
          <router-link v-if="userRole === 'etudiant'" to="/dashboard-etudiant" class="nav-link">
            Mon Espace
          </router-link>
          
          <!-- Liens pour responsables -->
          <template v-if="userRole === 'responsable'">
            <router-link to="/dashboard-responsable" class="nav-link">Mes Clubs</router-link>
            <router-link to="/clubs/create" class="nav-link">Créer un Club</router-link>
            <router-link to="/events/create" class="nav-link">Créer un Événement</router-link>
          </template>
          
          <!-- Bouton de déconnexion -->
          <button @click="logout" class="nav-link logout-btn">Déconnexion</button>
        </template>
        
        <template v-else>
          <router-link to="/login" class="nav-link">Connexion</router-link>
          <router-link to="/register" class="nav-link btn-register">Inscription</router-link>
        </template>
      </div>
    </div>
  </nav>
</template>

<script>
import api from '../services/api'

export default {
  name: 'Navbar',
  data() {
    return {
      isLoggedIn: false,
      userRole: null
    }
  },
  mounted() {
    this.checkAuth()
  },
  methods: {
    checkAuth() {
      const token = localStorage.getItem('token')
      const user = localStorage.getItem('user')
      
      if (token && user) {
        this.isLoggedIn = true
        this.userRole = JSON.parse(user).role
      }
    },
    async logout() {
      try {
        await api.post('/logout')
      } catch (err) {
        console.error('Erreur lors de la déconnexion', err)
      } finally {
        localStorage.removeItem('token')
        localStorage.removeItem('user')
        this.isLoggedIn = false
        this.userRole = null
        this.$router.push('/login')
      }
    }
  },
  watch: {
    '$route'() {
      this.checkAuth()
    }
  }
}
</script>

<style scoped>
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  background: linear-gradient(90deg, #001f66, #0047ab);
  color: white;
  padding: 10px 0;
  z-index: 1000;
}

.navbar-content {
  max-width: 1200px;
  margin: auto;
  padding: 0 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  font-size: 1.6rem;
  font-weight: bold;
  color: #ffcc00;
  text-decoration: none;
}

.nav-links {
  display: flex;
  gap: 25px;
}

.nav-link {
  color: white;
  font-weight: bold;
  font-size: 1rem;
  text-decoration: none;
}

.nav-link:hover {
  color: #ffcc00;
}

.logout-btn {
  background: transparent;
  border: none;
  cursor: pointer;
  font-family: inherit;
  font-size: 1rem;
}

.btn-register {
  background-color: #ffcc00;
  color: #001f66;
  padding: 8px 16px;
  border-radius: 6px;
  transition: all 0.3s ease;
}

.btn-register:hover {
  background-color: #e6b800;
  color: #001f66;
}
</style>
