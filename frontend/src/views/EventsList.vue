<template>
  <div class="events-list-page">
    <h1>Événements</h1>
    
    <div class="filters">
      <input 
        v-model="searchDate" 
        type="date" 
        @change="fetchEvents"
        placeholder="Filtrer par date"
      />
    </div>

    <div class="events-grid">
      <div v-for="event in events" :key="event.id" class="event-card">
        <h3>{{ event.titre }}</h3>
        <p class="event-date">📅 {{ formatDate(event.date) }}</p>
        <p class="event-location">📍 {{ event.lieu }}</p>
        <p class="event-description">{{ truncate(event.description, 100) }}</p>
        <p v-if="event.club" class="event-club"><strong>Club :</strong> {{ event.club.nom }}</p>
        <button @click="viewDetails(event.id)">Voir détails</button>
      </div>
    </div>
    
    <p v-if="events.length === 0" class="no-events">Aucun événement trouvé.</p>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'EventsList',
  data() {
    return {
      events: [],
      searchDate: ''
    }
  },
  async mounted() {
    await this.fetchEvents()
  },
  methods: {
    async fetchEvents() {
      try {
        let url = '/evenements'
        if (this.searchDate) {
          url += `?date=${this.searchDate}`
        }
        const res = await api.get(url)
        this.events = res.data
      } catch (err) {
        console.error('Erreur lors du chargement des événements', err)
      }
    },
    viewDetails(id) {
      this.$router.push(`/events/${id}`)
    },
    formatDate(dateString) {
      const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' }
      return new Date(dateString).toLocaleDateString('fr-FR', options)
    },
    truncate(text, length) {
      if (!text) return ''
      return text.length > length ? text.substring(0, length) + '...' : text
    }
  }
}
</script>

<style scoped>
.events-list-page {
  padding: 60px 20px;
  background: linear-gradient(to right, #001f66, #0047ab);
  min-height: 100vh;
  color: white;
}

h1 {
  text-align: center;
  margin-bottom: 30px;
  font-size: 2.5rem;
}

.filters {
  margin: 20px auto;
  max-width: 1200px;
  text-align: center;
}

.filters input {
  padding: 12px 20px;
  font-size: 16px;
  border-radius: 8px;
  border: 2px solid white;
  background-color: white;
  color: #001f66;
  font-weight: bold;
  min-width: 250px;
}

.events-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 25px;
  margin-top: 30px;
  max-width: 1200px;
  margin-left: auto;
  margin-right: auto;
}

.event-card {
  background-color: white;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.2);
  transition: transform 0.3s ease;
  color: #001f33;
}

.event-card:hover {
  transform: translateY(-5px);
}

.event-card h3 {
  color: #001f66;
  margin-bottom: 15px;
  font-size: 1.5rem;
}

.event-date,
.event-location {
  color: #0047ab;
  margin: 8px 0;
  font-weight: 500;
}

.event-description {
  margin: 15px 0;
  line-height: 1.6;
  color: #333;
}

.event-club {
  color: #666;
  font-size: 0.9rem;
  margin-top: 10px;
}

button {
  margin-top: 15px;
  padding: 10px 20px;
  background-color: #001f66;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
  transition: background-color 0.3s ease;
  width: 100%;
}

button:hover {
  background-color: #003380;
}

.no-events {
  text-align: center;
  margin-top: 40px;
  font-size: 18px;
  font-weight: bold;
}
</style>
