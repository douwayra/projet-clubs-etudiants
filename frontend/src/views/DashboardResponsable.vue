<template>
  <div class="dashboard-responsable">
    <h2>Tableau de Bord - Responsable de Club</h2>

    <div class="actions">
      <router-link to="/clubs/create" class="btn-action">➕ Créer un nouveau club</router-link>
    </div>

    <div class="section">
      <h3>Mes Clubs</h3>
      <div v-if="clubs.length > 0" class="clubs-grid">
        <div v-for="club in clubs" :key="club.id" class="club-card">
          <h4>{{ club.nom }}</h4>
          <p><strong>Domaine :</strong> {{ club.domaine }}</p>
          <p>{{ club.description }}</p>
          
          <div class="club-stats" v-if="club.stats">
            <span>👥 {{ club.stats.membres || 0 }} membres</span>
            <span>📅 {{ club.stats.evenements_venir || 0 }} événements à venir</span>
          </div>

          <div class="club-actions">
            <button @click="viewClub(club.id)" class="btn-view">Voir détails</button>
            <button @click="createEventFor(club.id)" class="btn-create">Créer événement</button>
          </div>

          <div class="events-section" v-if="club.evenements && club.evenements.length > 0">
            <h5>Événements récents</h5>
            <ul class="events-list">
              <li v-for="event in club.evenements.slice(0, 3)" :key="event.id">
                <strong>{{ event.titre }}</strong> - {{ formatDate(event.date) }}
              </li>
            </ul>
          </div>
        </div>
      </div>
      <p v-else class="empty-message">
        Vous n'avez pas encore créé de club. 
        <router-link to="/clubs/create">Créez votre premier club</router-link>
      </p>
    </div>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'DashboardResponsable',
  data() {
    return {
      clubs: []
    }
  },
  async mounted() {
    await this.loadClubs()
  },
  methods: {
    async loadClubs() {
      try {
        const userRes = await api.get('/me')
        const userId = userRes.data.id
        
        const res = await api.get('/clubs')
        this.clubs = res.data.filter(club => club.user_id === userId)
        
        // Charger les stats pour chaque club
        for (let club of this.clubs) {
          try {
            const statsRes = await api.get(`/clubs/${club.id}/stats`)
            club.stats = statsRes.data
          } catch (err) {
            console.error(`Erreur stats pour club ${club.id}`, err)
          }
        }
      } catch (err) {
        console.error('Erreur lors du chargement des clubs', err)
      }
    },
    viewClub(id) {
      this.$router.push(`/clubs/${id}`)
    },
    createEventFor(clubId) {
      this.$router.push(`/events/create?club_id=${clubId}`)
    },
    formatDate(dateString) {
      const options = { year: 'numeric', month: 'long', day: 'numeric' }
      return new Date(dateString).toLocaleDateString('fr-FR', options)
    }
  }
}
</script>

<style scoped>
.dashboard-responsable {
  max-width: 1200px;
  margin: 60px auto;
  padding: 30px;
}

h2 {
  color: #001f66;
  font-size: 2rem;
  margin-bottom: 20px;
  text-align: center;
}

.actions {
  text-align: center;
  margin-bottom: 40px;
}

.btn-action {
  display: inline-block;
  padding: 15px 30px;
  background: linear-gradient(135deg, #001f66, #0047ab);
  color: white;
  text-decoration: none;
  border-radius: 10px;
  font-weight: bold;
  font-size: 1.1rem;
  transition: transform 0.3s ease;
}

.btn-action:hover {
  transform: translateY(-3px);
}

.section {
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.section h3 {
  color: #0047ab;
  margin-bottom: 25px;
  font-size: 1.5rem;
  border-bottom: 3px solid #ffcc00;
  padding-bottom: 10px;
}

.clubs-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 25px;
}

.club-card {
  background: #f9f9f9;
  padding: 25px;
  border-radius: 10px;
  border-left: 4px solid #0047ab;
}

.club-card h4 {
  color: #001f66;
  margin-bottom: 10px;
  font-size: 1.4rem;
}

.club-stats {
  display: flex;
  gap: 15px;
  margin: 15px 0;
  padding: 10px;
  background: white;
  border-radius: 8px;
  font-size: 0.9rem;
}

.club-stats span {
  color: #0047ab;
  font-weight: 600;
}

.club-actions {
  display: flex;
  gap: 10px;
  margin-top: 15px;
}

.btn-view,
.btn-create {
  flex: 1;
  padding: 10px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
  transition: all 0.3s ease;
}

.btn-view {
  background-color: #001f66;
  color: white;
}

.btn-view:hover {
  background-color: #003380;
}

.btn-create {
  background-color: #ffcc00;
  color: #001f66;
}

.btn-create:hover {
  background-color: #e6b800;
}

.events-section {
  margin-top: 20px;
  padding-top: 15px;
  border-top: 1px solid #ddd;
}

.events-section h5 {
  color: #0047ab;
  margin-bottom: 10px;
  font-size: 1rem;
}

.events-list {
  list-style: none;
  padding: 0;
}

.events-list li {
  padding: 8px 0;
  color: #333;
  font-size: 0.9rem;
}

.empty-message {
  text-align: center;
  color: #666;
  font-style: italic;
  padding: 40px;
  font-size: 1.1rem;
}

.empty-message a {
  color: #0047ab;
  text-decoration: underline;
  font-weight: bold;
}
</style>
