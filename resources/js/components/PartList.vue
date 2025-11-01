<template>
  <div>
    <div class="mb-3">
      <label class="form-label">Filtrovať podľa auta:</label>
      <select v-model="filterCarId" class="form-select w-auto">
        <option value="">Všetky</option>
        <option v-for="car in cars" :key="car.id" :value="car.id">{{ car.name }}</option>
      </select>
    </div>

    <table class="table table-striped">
      <thead>
        <tr>
          <th>Názov dielu</th>
          <th>Serialnumber</th>
          <th>Auto</th>
          <th>Akcie</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="part in filteredParts" :key="part.id">
          <td>{{ part.name }}</td>
          <td>{{ part.serialnumber }}</td>
          <td>{{ getCarName(part.car_id) }}</td>
          <td>
            <a :href="`/parts/${part.id}/edit`" class="btn btn-warning btn-sm">Upraviť</a>
            <form :action="`/parts/${part.id}`" method="POST" style="display:inline;">
              <input type="hidden" name="_token" :value="csrfToken">
              <input type="hidden" name="_method" value="DELETE">
              <button class="btn btn-danger btn-sm" onclick="return confirm('Naozaj vymazať?')">Vymazať</button>
            </form>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  parts: Array,
  cars: Array
})

const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content')
const filterCarId = ref('')

const filteredParts = computed(() => {
  if (!filterCarId.value) return props.parts
  return props.parts.filter(p => p.car_id == filterCarId.value)
})

function getCarName(carId) {
  const car = props.cars.find(c => c.id == carId)
  return car ? car.name : ''
}
</script>