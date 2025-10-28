<template>
  <div>
    <h1>Catalogue des clubs</h1>

    <label>Domaine :</label>
    <select v-model="domaineFiltre" @change="chargerClubs">
      <option value="">Tous</option>
      <option value="Sport">Sport</option>
      <option value="Culture">Culture</option>
      <option value="Tech">Tech</option>
    </select>

    <div class="clubs">
      <ClubCard v-for="club in clubs" :key="club.id" :club="club" />
    </div>
  </div>
</template>

<script>
import axios from '../services/api'
import ClubCard from '../components/ClubCard.vue'

export default {
  name: 'Home',
  components: { ClubCard },
  data() {
    return {
      clubs: [],
      domaineFiltre: ''
    }
  },
  mounted() {
    this.chargerClubs()
  },
  methods: {
    async chargerClubs() {
      try {
        const response = await axios.get('/clubs', {
          params: { domaine: this.domaineFiltre }
        })
        this.clubs = response.data
      } catch (error) {
        console.error('Erreur chargement clubs :', error)
      }
    }
  }
}
</script>

<style scoped>
.clubs {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
}
</style>
