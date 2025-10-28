<template>
  <div class="register-page">
    <div class="register-card">
      <img src="@/assets/logo-ecole.png" class="logo" alt="Logo Sup de Co" />
      <h2>Créer un compte</h2>
      <form @submit.prevent="register">
        <input v-model="name" type="text" placeholder="Nom complet" required />
        <input v-model="email" type="email" placeholder="Adresse email" required />
        <input v-model="password" type="password" placeholder="Mot de passe" required />
        <select v-model="role" required>
          <option disabled value="">Rôle</option>
          <option value="etudiant">Étudiant</option>
          <option value="responsable">Responsable</option>
        </select>
        <button type="submit">S'inscrire</button>
        <p class="error" v-if="error">{{ error }}</p>
      </form>
    </div>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'Register',
  data() {
    return {
      name: '',
      email: '',
      password: '',
      role: '',
      error: ''
    }
  },
  methods: {
    async register() {
      try {
        await api.post('/register', {
          name: this.name,
          email: this.email,
          password: this.password,
          role: this.role
        })

        const loginRes = await api.post('/login', {
          email: this.email,
          password: this.password
        })

        localStorage.setItem('token', loginRes.data.token)
        localStorage.setItem('user', JSON.stringify(loginRes.data.user))

        // Redirection selon le rôle
        const userRole = loginRes.data.user.role
        if (userRole === 'responsable') {
          this.$router.push('/dashboard-responsable')
        } else if (userRole === 'etudiant') {
          this.$router.push('/dashboard-etudiant')
        } else {
          this.$router.push('/clubs')
        }
      } catch (err) {
        this.error = err.response?.data?.message || "Erreur d'inscription"
      }
    }
  }
}
</script>

<style scoped>
.register-page {
  width: 100vw;
  height: 100vh;
  background: linear-gradient(135deg, #ffcc00, #0047ab);
  display: flex;
  justify-content: center;
  align-items: center;
}

.register-card {
  background-color: #fff;
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
  max-width: 400px;
  width: 90%;
  text-align: center;
}

.logo {
  width: 80px;
  margin-bottom: 20px;
}

h2 {
  margin-bottom: 20px;
  color: #001f66;
}

input, select {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 16px;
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
  font-weight: bold;
}
</style>
