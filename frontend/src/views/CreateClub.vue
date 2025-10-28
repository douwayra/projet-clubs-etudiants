<template>
  <div class="create-club-page">
    <h2>Créer un club</h2>
    <form @submit.prevent="createClub">
      <input v-model="form.nom" type="text" placeholder="Nom du club" required />
      <textarea v-model="form.description" placeholder="Description" required></textarea>
      <select v-model="form.domaine" required>
        <option value="">Sélectionner un domaine</option>
        <option value="Sport">Sport</option>
        <option value="Culture">Culture</option>
        <option value="Technologie">Technologie</option>
        <option value="Artistique">Artistique</option>
        <option value="Scientifique">Scientifique</option>
        <option value="Social">Social</option>
        <option value="Autre">Autre</option>
      </select>
      <input v-model="form.logo" type="text" placeholder="URL du logo (optionnel)" />
      <input v-model="form.reseaux" type="text" placeholder="Réseaux sociaux (optionnel)" />
      <button type="submit">Créer</button>
      <p class="error" v-if="error">{{ error }}</p>
      <p class="success" v-if="success">{{ success }}</p>
    </form>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'CreateClub',
  data() {
    return {
      form: {
        nom: '',
        description: '',
        domaine: '',
        logo: '',
        reseaux: ''
      },
      error: '',
      success: ''
    }
  },
  methods: {
    async createClub() {
      try {
        await api.post('/clubs', this.form)
        this.success = 'Club créé avec succès !'
        setTimeout(() => {
          this.$router.push('/clubs')
        }, 1500)
      } catch (err) {
        this.error = err.response?.data?.message || 'Erreur lors de la création du club.'
      }
    }
  }
}
</script>

<style scoped>
.create-club-page {
  max-width: 600px;
  margin: auto;
  padding: 2rem;
  background: #f9f9f9;
  border-radius: 12px;
}
input, textarea, button {
  display: block;
  width: 100%;
  margin-bottom: 1rem;
  padding: 0.75rem;
}
button {
  background-color: #001f66;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}
.error {
  color: red;
  font-weight: bold;
}
</style>