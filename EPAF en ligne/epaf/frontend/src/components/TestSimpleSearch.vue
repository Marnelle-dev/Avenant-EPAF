<template>
  <div class="container">
    <h1>🧪 Test Simple - Recherche Contrat</h1>
    
    <div class="search-section">
      <input 
        v-model="searchQuery" 
        placeholder="Entrez un numéro de police..."
        @keyup.enter="searchContrat"
      />
      <button @click="searchContrat" :disabled="loading">
        {{ loading ? 'Recherche...' : 'Rechercher' }}
      </button>
    </div>

    <div class="result-section">
      <h3>Résultat de la recherche :</h3>
      <pre>{{ JSON.stringify(result, null, 2) }}</pre>
    </div>

    <div class="debug-section">
      <h3>Debug Info :</h3>
      <p><strong>Search Query:</strong> {{ searchQuery }}</p>
      <p><strong>Loading:</strong> {{ loading }}</p>
      <p><strong>Result Type:</strong> {{ typeof result }}</p>
      <p><strong>Result Success:</strong> {{ result?.success }}</p>
      <p><strong>Result Contrat:</strong> {{ result?.contrat ? 'EXISTE' : 'N\'EXISTE PAS' }}</p>
      <p><strong>Contrat ID:</strong> {{ result?.contrat?.id }}</p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import server from '../axios'

const searchQuery = ref('')
const loading = ref(false)
const result = ref(null)

const searchContrat = async () => {
  if (!searchQuery.value.trim()) {
    alert('Veuillez entrer un numéro de police')
    return
  }

  loading.value = true
  result.value = null

  try {
    console.log('🔍 Début de la recherche pour:', searchQuery.value)
    
    const response = await server.get(`/api/contrats/recherche/${searchQuery.value}`)
    console.log('📡 Réponse complète:', response)
    console.log('📊 Données de la réponse:', response.data)
    
    result.value = response.data
    
    console.log('✅ Résultat stocké:', result.value)
    console.log('✅ Success:', result.value?.success)
    console.log('✅ Contrat:', result.value?.contrat)
    
    if (result.value?.success && result.value?.contrat) {
      console.log('🎉 Contrat trouvé avec succès!')
    } else {
      console.log('⚠️ Contrat non trouvé ou erreur')
    }
    
  } catch (error) {
    console.error('❌ Erreur lors de la recherche:', error)
    result.value = { error: error.message }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.container {
  max-width: 800px;
  margin: 20px auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

.search-section {
  margin: 20px 0;
  display: flex;
  gap: 10px;
}

.search-section input {
  flex: 1;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.search-section button {
  padding: 10px 20px;
  background: #007bff;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.search-section button:disabled {
  background: #6c757d;
  cursor: not-allowed;
}

.result-section {
  margin: 20px 0;
  padding: 15px;
  background: #f8f9fa;
  border: 1px solid #dee2e6;
  border-radius: 4px;
}

.result-section pre {
  background: white;
  padding: 10px;
  border-radius: 4px;
  overflow-x: auto;
}

.debug-section {
  margin: 20px 0;
  padding: 15px;
  background: #e3f2fd;
  border: 1px solid #2196f3;
  border-radius: 4px;
}

.debug-section p {
  margin: 5px 0;
}
</style> 