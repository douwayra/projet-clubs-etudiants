<template>
  <div class="create-club-page">
    <div class="form-card">
      <h1>Ajouter un Club</h1>
      <form @submit.prevent="submitForm">
        <input v-model="nom" type="text" placeholder="Nom du club" required />
        <textarea v-model="description" placeholder="Description du club" required></textarea>
        <button type="submit">Créer le club</button>
        <p class="error" v-if="error">{{ error }}</p>
        <p class="success" v-if="success">{{ success }}</p>
      </form>
    </div>
  </div>
</template>

<script>
import axios from '../services/api'

export default {
  name: 'ClubsCreate',
  data() {
    return {
      nom: '',
      description: '',
      error: '',
      success: ''
    }
  },
  mounted() {
    const user = localStorage.getItem('user')
    if (!user || !['responsable', 'admin'].includes(JSON.parse(user).role)) {
      this.$router.push('/')
    }
  },
  methods: {
    async submitForm() {
      try {
        const token = localStorage.getItem('token')
        await axios.post('/clubs', {
          nom: this.nom,
          description: this.description
        }, {
          headers: {
            Authorization: `Bearer ${token}`
          }
        })
        this.success = 'Club ajouté avec succès !'
        this.nom = ''
        this.description = ''
      } catch (err) {
        this.error = err.response?.data?.message || 'Erreur lors de la création du club.'
      }
    }
  }
}
</script>

<style scoped>
.create-club-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #ffcc00, #0047ab);
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px;
}

.form-card {
  background-color: white;
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
  max-width: 500px;
  width: 100%;
  color: #001f66;
}

h1 {
  margin-bottom: 20px;
  font-weight: bold;
  text-align: center;
}

input, textarea {
  width: 100%;
  padding: 12px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 16px;
  resize: none;
}

button {
  width: 100%;
  padding: 12px;
  background-color: #001f66;
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background-color: #003580;
}

.error {
  color: red;
  margin-top: 10px;
  text-align: center;
}

.success {
  color: green;
  margin-top: 10px;
  text-align: center;
}
</style>
allos