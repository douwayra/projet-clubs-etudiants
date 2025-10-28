<template>
  <div class="club-card">
    <img v-if="club.logo" :src="club.logo" alt="Logo" class="club-logo" />
    <h3>{{ club.nom }}</h3>
    <p><strong>Domaine :</strong> {{ club.domaine }}</p>
    <p>{{ club.description }}</p>
    <router-link :to="`/clubs/${club.id}`" class="details-link">Voir plus</router-link>
  </div>
</template>

<script>
export default {
  name: 'ClubCard',
  props: {
    club: Object
  }
}
</script>

<style scoped>
.club-card {
  border: 1px solid #ccc;
  border-radius: 10px;
  padding: 16px;
  margin: 10px;
  width: 250px;
  text-align: left;
  box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
}
.club-logo {
  width: 100%;
  max-height: 120px;
  object-fit: cover;
  border-radius: 8px;
}
.details-link {
  color: blue;
  font-weight: bold;
  text-decoration: none;
}
</style>
