<template>
  <div class="clubs-page">
    <div class="clubs-header">
      <h1>Liste des Clubs</h1>
      <button v-if="userRole === 'responsable' || userRole === 'admin'" @click="$router.push('/clubs/ajouter')">
        + Ajouter un club
      </button>
    </div>

    <transition-group name="fade" tag="div" class="clubs-list">
      <div v-for="club in clubs" :key="club.id" class="club-card">
        <h2>{{ club.nom }}</h2>
        <p>{{ club.description }}</p>
      </div>
    </transition-group>
  </div>
</template>

<script>
import axios from '../services/api'

export default {
  name: 'ClubsView',
  data() {
    return {
      clubs: [],
      userRole: ''
    }
  },
  async created() {
    try {
      const res = await axios.get('/clubs')
      this.clubs = res.data

      const user = localStorage.getItem('user')
      if (user) {
        this.userRole = JSON.parse(user).role
      }
    } catch (err) {
      console.error('Erreur chargement clubs:', err)
    }
  }
}
</script>

<style scoped>
.clubs-page {
  min-height: 100vh;
  padding: 40px;
  background: linear-gradient(135deg, #ffcc00, #0047ab);
  color: #fff;
  font-family: 'Segoe UI', sans-serif;
}

.clubs-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.clubs-header h1 {
  font-size: 2.5rem;
  font-weight: bold;
}

.clubs-header button {
  background: #001f66;
  color: #fff;
  border: none;
  padding: 10px 18px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: background 0.3s ease;
}

.clubs-header button:hover {
  background: #003580;
}

.clubs-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
}

.club-card {
  background: white;
  color: #001f66;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  transition: transform 0.3s;
}

.club-card:hover {
  transform: translateY(-5px);
}

.fade-enter-active, .fade-leave-active {
  transition: opacity 0.6s;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
