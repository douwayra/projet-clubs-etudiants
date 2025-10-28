<template>
  <div class="event-detail-page" v-if="event">
    <div class="event-header">
      <h2>{{ event.titre }}</h2>
      <p class="event-date">📅 {{ formatDate(event.date) }}</p>
      <p class="event-location">📍 {{ event.lieu }}</p>
    </div>

    <div class="event-info">
      <h3>Description</h3>
      <p class="description">{{ event.description }}</p>
      
      <div class="club-info" v-if="event.club">
        <h3>Organisé par</h3>
        <p><strong>{{ event.club.nom }}</strong> ({{ event.club.domaine }})</p>
        <button @click="viewClub(event.club.id)" class="btn-secondary">Voir le club</button>
      </div>
    </div>

    <button @click="inscrireAEvenement" class="btn-inscription">S'inscrire à cet événement</button>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'EventDetail',
  data() {
    return {
      event: null
    }
  },
  async mounted() {
    await this.loadEvent()
  },
  methods: {
    async loadEvent() {
      try {
        const id = this.$route.params.id
        const res = await api.get(`/evenements/${id}`)
        this.event = res.data
      } catch (err) {
        console.error('Erreur lors du chargement de l\'événement', err)
        alert('Impossible de charger l\'événement')
      }
    },
    async inscrireAEvenement() {
      try {
        await api.post(`/evenements/${this.event.id}/inscription`)
        alert('Inscription réussie ! Vous recevrez des rappels avant l\'événement.')
      } catch (err) {
        if (err.response?.status === 409) {
          alert('Vous êtes déjà inscrit à cet événement.')
        } else {
          alert('Erreur lors de l\'inscription.')
        }
      }
    },
    viewClub(id) {
      this.$router.push(`/clubs/${id}`)
    },
    formatDate(dateString) {
      const options = { 
        weekday: 'long',
        year: 'numeric', 
        month: 'long', 
        day: 'numeric', 
        hour: '2-digit', 
        minute: '2-digit' 
      }
      return new Date(dateString).toLocaleDateString('fr-FR', options)
    }
  }
}
</script>

<style scoped>
.event-detail-page {
  max-width: 800px;
  margin: 60px auto;
  padding: 40px;
  background: white;
  border-radius: 16px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
}

.event-header {
  text-align: center;
  padding-bottom: 30px;
  border-bottom: 2px solid #f0f0f0;
  margin-bottom: 30px;
}

.event-header h2 {
  color: #001f66;
  font-size: 2.2rem;
  margin-bottom: 15px;
}

.event-date,
.event-location {
  font-size: 1.2rem;
  color: #0047ab;
  margin: 8px 0;
  font-weight: 500;
}

.event-info {
  margin-bottom: 30px;
}

.event-info h3 {
  color: #001f66;
  margin-top: 25px;
  margin-bottom: 15px;
  font-size: 1.5rem;
}

.description {
  font-size: 1.1rem;
  line-height: 1.8;
  color: #333;
}

.club-info {
  background: #f9f9f9;
  padding: 20px;
  border-radius: 10px;
  margin-top: 20px;
}

.club-info p {
  margin: 10px 0;
  font-size: 1.1rem;
}

.btn-inscription {
  display: block;
  width: 100%;
  padding: 15px;
  background: linear-gradient(135deg, #001f66, #0047ab);
  color: white;
  font-size: 1.2rem;
  font-weight: bold;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  margin-top: 30px;
}

.btn-inscription:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0, 71, 171, 0.4);
}

.btn-secondary {
  margin-top: 10px;
  padding: 10px 20px;
  background-color: #ffcc00;
  color: #001f66;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: background-color 0.3s ease;
}

.btn-secondary:hover {
  background-color: #e6b800;
}
</style>
