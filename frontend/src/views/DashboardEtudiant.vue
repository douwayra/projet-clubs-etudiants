<template>
  <div class="dashboard-etudiant">
    <h2>Mon Tableau de Bord Étudiant</h2>

    <div class="section">
      <h3>Mes Clubs</h3>
      <div v-if="clubs.length > 0" class="clubs-grid">
        <div v-for="club in clubs" :key="club.id" class="club-card">
          <h4>{{ club.nom }}</h4>
          <p><strong>Domaine :</strong> {{ club.domaine }}</p>
          <p>{{ club.description }}</p>
          <button @click="viewClub(club.id)">Voir détails</button>
        </div>
      </div>
      <p v-else class="empty-message">Vous n'êtes inscrit à aucun club pour le moment.</p>
    </div>

    <div class="section">
      <h3>Mes Événements à Venir</h3>
      <div v-if="evenements.length > 0" class="events-list">
        <div v-for="event in evenements" :key="event.id" class="event-card">
          <h4>{{ event.titre }}</h4>
          <p><strong>Date :</strong> {{ formatDate(event.date) }}</p>
          <p><strong>Lieu :</strong> {{ event.lieu }}</p>
          <button @click="viewEvent(event.id)">Voir détails</button>
        </div>
      </div>
      <p v-else class="empty-message">Aucun événement à venir pour le moment.</p>
    </div>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'DashboardEtudiant',
  data() {
    return {
      clubs: [],
      evenements: []
    }
  },
  async mounted() {
    await this.loadData()
  },
  methods: {
    async loadData() {
      try {
        const [clubsRes, eventsRes] = await Promise.all([
          api.get('/mes-inscriptions-clubs'),
          api.get('/mes-inscriptions-evenements')
        ])

        this.clubs = clubsRes.data
        this.evenements = eventsRes.data.filter(e => new Date(e.date) >= new Date())
      } catch (err) {
        console.error('Erreur lors du chargement des données', err)
      }
    },
    viewClub(id) {
      this.$router.push(`/clubs/${id}`)
    },
    viewEvent(id) {
      this.$router.push(`/events/${id}`)
    },
    formatDate(dateString) {
      const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' }
      return new Date(dateString).toLocaleDateString('fr-FR', options)
    }
  }
}
</script>

<style scoped>
.dashboard-etudiant {
  max-width: 1200px;
  margin: 60px auto;
  padding: 30px;
}

h2 {
  color: #001f66;
  font-size: 2rem;
  margin-bottom: 30px;
  text-align: center;
}

.section {
  margin-bottom: 50px;
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.section h3 {
  color: #0047ab;
  margin-bottom: 20px;
  font-size: 1.5rem;
  border-bottom: 3px solid #ffcc00;
  padding-bottom: 10px;
}

.clubs-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
}

.club-card {
  background: #f9f9f9;
  padding: 20px;
  border-radius: 10px;
  border-left: 4px solid #0047ab;
  transition: transform 0.3s ease;
}

.club-card:hover {
  transform: translateY(-5px);
}

.club-card h4 {
  color: #001f66;
  margin-bottom: 10px;
}

.events-list {
  display: grid;
  gap: 15px;
}

.event-card {
  background: #f9f9f9;
  padding: 20px;
  border-radius: 10px;
  border-left: 4px solid #ffcc00;
}

.event-card h4 {
  color: #001f66;
  margin-bottom: 10px;
}

button {
  margin-top: 10px;
  padding: 10px 20px;
  background-color: #001f66;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
  transition: background-color 0.3s ease;
}

button:hover {
  background-color: #003380;
}

.empty-message {
  text-align: center;
  color: #666;
  font-style: italic;
  padding: 30px;
}
</style>
