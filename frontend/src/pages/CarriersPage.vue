<template>
  <div class="container">
    <div class="pageHeader">
      <p class="pageTitle">Carrier List</p>
      <button class="btnPrimary" @click="openNew">New Carrier</button>
    </div>

    <div v-if="err" class="err">{{ err }}</div>

    <div class="card">

      <div class="dtControls">
        <div class="dtLeft">
          <span>Show</span>
          <select class="dtSelect" v-model.number="pageSize" @change="page=1">
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
          <span>entries</span>
        </div>

        <div class="dtRight">
          <label class="dtSearchLabel">Search:</label>
          <input class="dtSearchInput" v-model.trim="q" />
        </div>
      </div>

      <table class="table striped compact">
        <thead>
        <tr>
          <th>Carrier Name</th>
          <th>Billing Emails</th>
          <th class="colGps" style="text-align: center">Map Link</th>
          <th class="colSafer" style="text-align: center">SAFER Info</th>
        </tr>
        </thead>

        <tbody>
        <tr v-for="c in paged" :key="c.id_carrier">
          <td>
            <a href="#" class="link" @click.prevent="openEdit(c)">
              {{ c.carrier_name }}
            </a>
          </td>

          <td>{{ c.billing_emails || '' }}</td>

          <td class="colGps" style="text-align: center">
            <a
                v-if="hasGps(c)"
                :href="mapUrl(c)"
                target="_blank"
                class="mapLink"
            >
              🗺️
            </a>
            <span v-else>—</span>
          </td>

          <td class="colSafer" style="text-align: center">
            <a
                v-if="c.usdot_number"
                :href="saferUrl(c.usdot_number)"
                target="_blank"
                class="saferLink"
            >
              SAFER
            </a>
            <span v-else>—</span>
          </td>
        </tr>
        </tbody>
      </table>

      <div class="dtFooter">
        <div>
          Showing {{ startRow }} to {{ endRow }} of {{ filtered.length }}
        </div>

        <div>
          <button class="dtPagerBtn" :disabled="page<=1" @click="page--">Previous</button>
          <button class="dtPagerBtn" :disabled="page>=totalPages" @click="page++">Next</button>
        </div>
      </div>
    </div>

    <CarrierModal
        :open="modalOpen"
        :carrier="selected"
        @close="modalOpen=false"
        @saved="onChanged"
    />
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import CarrierModal from '../components/CarrierModal.vue'
import { listCarriers } from '../api/carriers'

const rows = ref([])
const err = ref('')
const q = ref('')

const page = ref(1)
const pageSize = ref(25) // ✅ default 25

const modalOpen = ref(false)
const selected = ref(null)

onMounted(() => reload())
watch(q, () => page.value = 1)

async function reload() {
  const data = await listCarriers()
  rows.value = Array.isArray(data) ? data : (data?.data ?? [])
}

function openEdit(c){ selected.value = c; modalOpen.value = true }
function openNew(){ selected.value = null; modalOpen.value = true }

const filtered = computed(() => {
  if (!q.value) return rows.value
  return rows.value.filter(c =>
      JSON.stringify(c).toLowerCase().includes(q.value.toLowerCase())
  )
})

const totalPages = computed(() => Math.ceil(filtered.value.length / pageSize.value))
const paged = computed(() => {
  const start = (page.value - 1) * pageSize.value
  return filtered.value.slice(start, start + pageSize.value)
})

const startRow = computed(() => (filtered.value.length ? (page.value - 1) * pageSize.value + 1 : 0))
const endRow = computed(() => Math.min(page.value * pageSize.value, filtered.value.length))

function hasGps(c){
  return c.latitude && c.longitude
}

function mapUrl(c){
  return `http://maps.google.com/?q=${c.latitude},${c.longitude}`
}

function saferUrl(dot){
  return `https://safer.fmcsа.dot.gov/query.asp?searchtype=ANY&query_type=queryCarrierSnapshot&query_param=USDOT&original_query_param=NAME&query_string=${dot}`
}

async function onChanged(){
  modalOpen.value=false
  await reload()
}
</script>
