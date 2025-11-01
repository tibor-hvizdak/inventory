import './bootstrap';
import { createApp } from 'vue'
import CarList from './components/CarList.vue'
import PartList from './components/PartList.vue';

const carListEl = document.getElementById('car-list')
if (carListEl) {
    const cars = JSON.parse(carListEl.dataset.cars)
    createApp(CarList, { cars }).mount('#car-list')
}

const partListEl = document.getElementById('part-list');
if (partListEl) {
    const parts = JSON.parse(partListEl.dataset.parts);
    const cars = JSON.parse(partListEl.dataset.cars);
    createApp(PartList, { parts, cars }).mount('#part-list');
}