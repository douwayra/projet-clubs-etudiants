<template>
  <div class="events-list-page">
    <div class="content">
      <h1>Liste des Événements</h1>
      <div class="actions" v-if="canCreate">
        <router-link to="/events/create" class="create-btn">Ajouter un événement</router-link>
      </div>
      <div v-if="events.length === 0" class="empty">Aucun événement pour le moment.</div>
      <ul v-else class="event-list">
        <li v-for="event in events" :key="event.id" class="event-item">
          <h2>{{ event.nom }}</h2>
          <p>{{ event.description }}</p>
          <p><strong>Date :</strong> {{ formatDate(event.date) }}</p>
        </li>
      </ul>
    </div>
  </div>
</template>

<script>
import axios from '../services/api'

export default {
  name: 'EventsList',
  data() {
    return {
      events: [],
      canCreate: false
    }
  },
  methods: {
    formatDate(date) {
      return new Date(date).toLocaleDateString()
    }
  },
  async mounted() {
    try {
      const token = localStorage.getItem('token')
      const user = JSON.parse(localStorage.getItem('user'))
      if (user && ['responsable', 'admin'].includes(user.role)) {
        this.canCreate = true
      }
      const res = await axios.get('/evenements', {
        headers: {
          Authorization: `Bearer ${token}`
        }
      })
      this.events = res.data
    } catch (err) {
      console.error('Erreur chargement événements', err)
    }
  }
}
</script>

<style scoped>
.events-list-page {
  min-height: 100vh;
  background: linear-gradient(to right, #0047ab, #ffcc00);
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 60px 20px;
  color: #001f66;
}

.content {
  max-width: 900px;
  width: 100%;
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

h1 {
  text-align: center;
  margin-bottom: 30px;
}

.actions {
  text-align: right;
  margin-bottom: 20px;
}

.create-btn {
  background-color: #001f66;
  color: white;
  padding: 10px 20px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: bold;
  transition: 0.3s;
}

.create-btn:hover {
  background-color: #003580;
}

.event-list {
  list-style: none;
  padding: 0;
}

.event-item {
  margin-bottom: 25px;
  padding-bottom: 15px;
  border-bottom: 1px solid #ccc;
}

.empty {
  text-align: center;
  color: #666;
  font-style: italic;
}
</style>
