<template>
  <div class="login-container">
    <h2>Connexion</h2>
    <form @submit.prevent="login">
      <input v-model="email" type="email" placeholder="Email" required />
      <input v-model="password" type="password" placeholder="Mot de passe" required />
      <button type="submit">Se connecter</button>
    </form>
    <p v-if="error" class="error">{{ error }}</p>
  </div>
</template>

<script>
import axios from '../services/api'

export default {
  name: 'Login',
  data() {
    return {
      email: '',
      password: '',
      error: ''
    }
  },
  methods: {
    async login() {
      try {
        const res = await axios.post('/login', {
          email: this.email,
          password: this.password
        })

        // Stocker le token
        localStorage.setItem('token', res.data.token)

        // Récupérer l'utilisateur connecté
        const user = await axios.get('/me', {
          headers: { Authorization: `Bearer ${res.data.token}` }
        })

        localStorage.setItem('user', JSON.stringify(user.data))

        // Rediriger selon le rôle
        if (user.data.role === 'etudiant') {
          this.$router.push('/dashboard/etudiant')
        } else if (user.data.role === 'responsable') {
          this.$router.push('/dashboard/responsable')
        } else {
          this.$router.push('/')
        }
      } catch (err) {
        this.error = 'Email ou mot de passe incorrect'
      }
    }
  }
}
</script>

<style scoped>
.login-container {
  max-width: 400px;
  margin: 50px auto;
  padding: 20px;
}
input {
  display: block;
  margin: 10px 0;
  width: 100%;
  padding: 8px;
}
.error {
  color: red;
  margin-top: 10px;
}
</style>
