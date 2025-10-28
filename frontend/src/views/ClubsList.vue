<template>
  <div class="clubs-list-page">
    <h1>Clubs Étudiants</h1>
    
    <div class="filters">
      <select v-model="selectedDomaine" @change="fetchClubs">
        <option value="">Tous les domaines</option>
        <option value="Sport">Sport</option>
        <option value="Culture">Culture</option>
        <option value="Technologie">Technologie</option>
        <option value="Artistique">Artistique</option>
        <option value="Scientifique">Scientifique</option>
        <option value="Social">Social</option>
        <option value="Autre">Autre</option>
      </select>
    </div>

    <div class="club-grid">
      <div v-for="club in clubs" :key="club.id" class="club-card">
        <h3>{{ club.nom }}</h3>
        <p>{{ club.description }}</p>
        <p><strong>Domaine :</strong> {{ club.domaine }}</p>
        <button @click="viewDetails(club.id)">Voir plus</button>
      </div>
    </div>
    
    <p v-if="clubs.length === 0" class="no-clubs">Aucun club trouvé pour ce domaine.</p>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'ClubsList',
  data() {
    return {
      clubs: [],
      selectedDomaine: ''
    }
  },
  methods: {
    async fetchClubs() {
      try {
        let url = '/clubs'
        if (this.selectedDomaine) {
          url += `?domaine=${this.selectedDomaine}`
        }
        const res = await api.get(url)
        this.clubs = res.data
      } catch (err) {
        console.error('Erreur lors du chargement des clubs', err)
      }
    },
    viewDetails(id) {
      this.$router.push(`/clubs/${id}`)
    }
  },
  mounted() {
    this.fetchClubs()
  }
}
</script>

<style scoped>
.clubs-list-page {
  padding: 60px 20px;
  background: linear-gradient(to right, #0047ab, #ffcc00);
  min-height: 100vh;
  color: #001f33;
}

.filters {
  margin: 20px auto;
  max-width: 1200px;
  text-align: center;
}

.filters select {
  padding: 12px 20px;
  font-size: 16px;
  border-radius: 8px;
  border: 2px solid #001f66;
  background-color: white;
  color: #001f66;
  font-weight: bold;
  cursor: pointer;
  min-width: 250px;
}

.club-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
  margin-top: 30px;
}

.club-card {
  background-color: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}

.club-card:hover {
  transform: translateY(-5px);
}

.no-clubs {
  text-align: center;
  margin-top: 40px;
  font-size: 18px;
  color: white;
  font-weight: bold;
}

button {
  margin-top: 10px;
  padding: 10px 15px;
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
</style>
