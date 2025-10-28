<template>
  <div class="create-event-page">
    <div class="form-card">
      <h2>Créer un événement</h2>
      <form @submit.prevent="submitEvent">
        <select v-model="clubId" required>
          <option value="">Sélectionner un club</option>
          <option v-for="club in mesClubs" :key="club.id" :value="club.id">
            {{ club.nom }}
          </option>
        </select>
        
        <input v-model="form.titre" type="text" placeholder="Titre de l'événement" required />
        <textarea v-model="form.description" placeholder="Description" required></textarea>
        <input v-model="form.date" type="datetime-local" required />
        <input v-model="form.lieu" type="text" placeholder="Lieu" required />
        
        <button type="submit">Créer l'événement</button>
        <p class="success" v-if="success">{{ success }}</p>
        <p class="error" v-if="error">{{ error }}</p>
      </form>
    </div>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'CreateEvent',
  data() {
    return {
      mesClubs: [],
      clubId: '',
      form: {
        titre: '',
        description: '',
        date: '',
        lieu: ''
      },
      error: '',
      success: ''
    }
  },
  async mounted() {
    await this.loadMesClubs()
  },
  methods: {
    async loadMesClubs() {
      try {
        const res = await api.get('/clubs')
        const userRes = await api.get('/me')
        const userId = userRes.data.id
        
        // Filtrer les clubs dont l'utilisateur est responsable
        this.mesClubs = res.data.filter(club => club.user_id === userId)
      } catch (err) {
        console.error('Erreur lors du chargement des clubs', err)
      }
    },
    async submitEvent() {
      try {
        await api.post('/evenements', {
          ...this.form,
          club_id: this.clubId
        })

        this.success = 'Événement créé avec succès !'
        this.form = { titre: '', description: '', date: '', lieu: '' }
        this.clubId = ''
        
        setTimeout(() => {
          this.$router.push('/dashboard-responsable')
        }, 1500)
      } catch (err) {
        this.error = err.response?.data?.message || 'Erreur lors de la création'
      }
    }
  }
}
</script>

<style scoped>
.create-event-page {
  min-height: 100vh;
  background: linear-gradient(to right, #0047ab, #ffcc00);
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 30px;
}

.form-card {
  background: white;
  border-radius: 16px;
  padding: 40px;
  width: 100%;
  max-width: 500px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
  animation: slideUp 0.6s ease;
}

h2 {
  text-align: center;
  color: #001f66;
  margin-bottom: 20px;
}

input, textarea {
  width: 100%;
  margin: 12px 0;
  padding: 12px;
  font-size: 16px;
  border: 1px solid #ccc;
  border-radius: 10px;
  resize: none;
}

button {
  width: 100%;
  padding: 12px;
  background-color: #001f66;
  color: white;
  font-weight: bold;
  border: none;
  border-radius: 10px;
  transition: 0.3s;
  margin-top: 10px;
}

button:hover {
  background-color: #003580;
}

.success {
  color: green;
  margin-top: 10px;
  font-weight: bold;
}

.error {
  color: red;
  margin-top: 10px;
  font-weight: bold;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(40px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
