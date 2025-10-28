<template>
  <div class="club-detail-page" v-if="club">
    <div class="club-header">
      <img v-if="club.logo" :src="club.logo" alt="Logo" class="club-logo" />
      <h2>{{ club.nom }}</h2>
      <p class="domaine"><strong>Domaine :</strong> {{ club.domaine }}</p>
    </div>

    <div class="club-info">
      <p class="description">{{ club.description }}</p>
      <p><strong>Responsable :</strong> {{ club.responsable?.name }}</p>
      <p v-if="club.reseaux"><strong>Réseaux sociaux :</strong> {{ club.reseaux }}</p>
    </div>

    <div class="stats" v-if="stats">
      <h3>Statistiques</h3>
      <div class="stats-grid">
        <div class="stat-card">
          <p class="stat-number">{{ stats.membres }}</p>
          <p class="stat-label">Membres</p>
        </div>
        <div class="stat-card">
          <p class="stat-number">{{ stats.evenements_venir }}</p>
          <p class="stat-label">Événements à venir</p>
        </div>
        <div class="stat-card">
          <p class="stat-number">{{ stats.evenements_passes }}</p>
          <p class="stat-label">Événements passés</p>
        </div>
      </div>
    </div>

    <button @click="inscrireAuClub" class="btn-inscription">S'inscrire à ce club</button>

    <div class="events-section">
      <h3>Événements à venir</h3>
      <div v-if="evenementsAVenir.length > 0" class="events-list">
        <div v-for="event in evenementsAVenir" :key="event.id" class="event-card">
          <h4>{{ event.titre }}</h4>
          <p><strong>Date :</strong> {{ formatDate(event.date) }}</p>
          <p><strong>Lieu :</strong> {{ event.lieu }}</p>
          <p>{{ event.description }}</p>
          <button @click="viewEvent(event.id)">Voir détails</button>
        </div>
      </div>
      <p v-else class="no-events">Aucun événement à venir pour le moment.</p>
    </div>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'ClubDetail',
  data() {
    return {
      club: null,
      evenementsAVenir: [],
      stats: null
    }
  },
  async mounted() {
    await this.loadClub()
    await this.loadStats()
  },
  methods: {
    async loadClub() {
      try {
        const id = this.$route.params.id
        const res = await api.get(`/clubs/${id}`)
        this.club = res.data
        this.evenementsAVenir = res.data.evenements.filter(e =>
          new Date(e.date) >= new Date()
        )
      } catch (err) {
        console.error('Erreur lors du chargement du club', err)
      }
    },
    async loadStats() {
      try {
        const id = this.$route.params.id
        const res = await api.get(`/clubs/${id}/stats`)
        this.stats = res.data
      } catch (err) {
        console.error('Erreur lors du chargement des statistiques', err)
      }
    },
    async inscrireAuClub() {
      try {
        await api.post(`/clubs/${this.club.id}/inscription`)
        alert('Inscription réussie !')
        await this.loadStats() // Recharger les stats
      } catch (err) {
        if (err.response?.status === 409) {
          alert('Vous êtes déjà inscrit à ce club.')
        } else {
          alert('Erreur lors de l\'inscription.')
        }
      }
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
.club-detail-page {
  max-width: 900px;
  margin: 60px auto;
  padding: 30px;
  background: white;
  border-radius: 16px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
}

.club-header {
  text-align: center;
  margin-bottom: 30px;
}

.club-logo {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 50%;
  margin-bottom: 20px;
}

h2 {
  color: #001f66;
  font-size: 2rem;
  margin-bottom: 10px;
}

.domaine {
  color: #0047ab;
  font-size: 1.1rem;
}

.club-info {
  margin-bottom: 30px;
  padding: 20px;
  background: #f9f9f9;
  border-radius: 12px;
}

.description {
  font-size: 1.1rem;
  line-height: 1.6;
  margin-bottom: 15px;
}

.stats {
  margin: 30px 0;
  padding: 20px;
  background: linear-gradient(135deg, #0047ab, #ffcc00);
  border-radius: 12px;
  color: white;
}

.stats h3 {
  text-align: center;
  margin-bottom: 20px;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 20px;
}

.stat-card {
  background: rgba(255, 255, 255, 0.2);
  padding: 20px;
  border-radius: 10px;
  text-align: center;
  backdrop-filter: blur(10px);
}

.stat-number {
  font-size: 2.5rem;
  font-weight: bold;
  margin: 0;
}

.stat-label {
  font-size: 1rem;
  margin: 5px 0 0 0;
}

.btn-inscription {
  display: block;
  width: 100%;
  padding: 15px;
  background-color: #001f66;
  color: white;
  font-size: 1.2rem;
  font-weight: bold;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: background-color 0.3s ease;
  margin: 20px 0;
}

.btn-inscription:hover {
  background-color: #003380;
}

.events-section {
  margin-top: 40px;
}

.events-section h3 {
  color: #001f66;
  margin-bottom: 20px;
}

.events-list {
  display: grid;
  gap: 20px;
}

.event-card {
  padding: 20px;
  background: #f9f9f9;
  border-radius: 10px;
  border-left: 4px solid #0047ab;
}

.event-card h4 {
  color: #001f66;
  margin-bottom: 10px;
}

.event-card button {
  margin-top: 10px;
  padding: 8px 15px;
  background-color: #0047ab;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
}

.event-card button:hover {
  background-color: #003380;
}

.no-events {
  text-align: center;
  color: #666;
  font-style: italic;
  padding: 20px;
}
</style>
