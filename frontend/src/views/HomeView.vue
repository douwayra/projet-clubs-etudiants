<template>
  <div class="home">
    <div class="hero">
      <img src="../assets/logo-ecole.png" alt="Logo" class="logo" />
      <h1>Bienvenue sur le Portail des Clubs Étudiants</h1>
      <p>Rejoignez les clubs et participez aux événements de l'école.</p>
      <div class="buttons">
        <router-link to="/login" class="btn primary">Se connecter</router-link>
        <router-link to="/register" class="btn outline">Créer un compte</router-link>
      </div>
    </div>
  </div>
</template>

<style scoped>
.home {
  min-height: 100vh;
  width: 100vw;
  overflow-x: hidden;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px 20px;
  background: linear-gradient(135deg, #ffcc00, #0047ab);
  text-align: center;
}

.hero {
  background-color: #ffffffee;
  padding: 50px;
  border-radius: 20px;
  color: #001f66;
  width: 90%;
  max-width: 800px;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.logo {
  width: 100px;
  margin-bottom: 20px;
}

.buttons {
  margin-top: 30px;
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

.btn {
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: bold;
  text-decoration: none;
  transition: all 0.3s ease;
}

.primary {
  background-color: #001f66;
  color: white;
}

.outline {
  border: 2px solid #001f66;
  color: #001f66;
  background-color: transparent;
}

.btn:hover {
  transform: translateY(-3px);
}
</style>
