<template>
  <div>
    <div class="mb-3">
      <label class="form-label">Filtrovať podľa registrácie:</label>
      <select v-model="filter" class="form-select w-auto">
        <option value="">Všetky</option>
        <option value="1">Registrované</option>
        <option value="0">Neregistrované</option>
      </select>
    </div>

    <table class="table table-striped">
      <thead>
        <tr>
          <th>Názov</th>
          <th>EČV</th>
          <th>Registrované</th>
          <th>Akcie</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="car in filteredCars" :key="car.id">
          <td>{{ car.name }}</td>
          <td>{{ car.registration_number || '-' }}</td>
          <td>{{ car.is_registered ? 'Áno' : 'Nie' }}</td>
          <td>
            <a :href="`/cars/${car.id}/edit`" class="btn btn-warning btn-sm">Upraviť</a>
            <form :action="`/cars/${car.id}`" method="POST" style="display:inline;">
              <input type="hidden" name="_token" :value="csrfToken">
              <input type="hidden" name="_method" value="DELETE">
              <button class="btn btn-danger btn-sm">Vymazať</button>
            </form>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

// Props z Blade
const props = defineProps({
  cars: Array
})

// CSRF token pre DELETE formuláre
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content')

// Filtrovanie registrovaných áut
const filter = ref('')

const filteredCars = computed(() => {
  if (filter.value === '') return props.cars
  return props.cars.filter(c => String(c.is_registered) === filter.value)
})
</script>