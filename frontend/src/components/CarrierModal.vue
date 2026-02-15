<template>
  <div v-if="open" class="modalOverlay" @click.self="emit('close')">
    <div class="modalCard">
      <div class="modalHeader">
        <div class="modalTitle">
          Carrier Form
          <span v-if="Number(form.is_deleted) === 1" class="pillDeleted">DELETED</span>
        </div>
        <button class="iconBtn" @click="emit('close')" aria-label="Close">✕</button>
      </div>

      <div class="modalBody">
        <div class="formTwoCol">
          <!-- LEFT -->
          <div class="formCol">
            <div class="row">
              <div class="lbl">Carrier Name:</div>
              <div class="ctl">
                <input class="input" v-model.trim="form.carrier_name" type="text" />
              </div>
            </div>

            <div class="row">
              <div class="lbl">Mailing Address:</div>
              <div class="ctl">
                <textarea class="textarea" v-model.trim="form.mailing_address" rows="3"></textarea>
              </div>
            </div>
          </div>

          <!-- RIGHT -->
          <div class="formCol">
            <div class="row">
              <div class="lbl">USDOT Number:</div>
              <div class="ctl">
                <input class="input" v-model.trim="form.usdot_number" type="text" />
              </div>
            </div>

            <div class="row">
              <div class="lbl">Drive ID:</div>
              <div class="ctl">
                <input class="input" v-model.trim="form.id_drive" type="text" />
              </div>
            </div>
          </div>
        </div>

        <!-- Billing (FULL WIDTH) -->
        <div class="row rowSpan">
          <div class="lbl">Billing Email(s):</div>
          <div class="ctl">
            <div class="billingHeader">
              <div class="billingHint">(separate multiple emails with a comma)</div>
            </div>

            <textarea
                class="textarea"
                v-model.trim="form.billing_emails"
                rows="3"
                maxlength="255"
            ></textarea>
          </div>
        </div>

        <!-- FIXED: Latitude label aligns like LEFT labels, Longitude label aligns like RIGHT (USDOT) labels -->
        <div class="formTwoCol rowSpan">
          <!-- LEFT column: Latitude -->
          <div class="formCol">
            <div class="row">
              <div class="lbl">Latitude:</div>
              <div class="ctl">
                <input
                    class="input inputSm"
                    v-model.trim="form.latitude"
                    type="text"
                    maxlength="12"
                />
              </div>
            </div>
          </div>

          <!-- RIGHT column: Longitude -->
          <div class="formCol">
            <div class="row">
              <div class="lbl">Longitude:</div>
              <div class="ctl">
                <input
                    class="input inputSm"
                    v-model.trim="form.longitude"
                    type="text"
                    maxlength="12"
                />
              </div>
            </div>
          </div>
        </div>

        <div v-if="error" class="err" style="margin-top:12px;">{{ error }}</div>
      </div>

      <div class="modalFooter">
        <div class="actions">
          <button
              v-if="!isNew && Number(form.is_deleted) === 0"
              class="btnDanger"
              :disabled="saving"
              @click="onDelete"
          >
            Delete
          </button>

          <button
              v-if="!isNew && Number(form.is_deleted) === 1"
              class="btn"
              :disabled="saving"
              @click="onRestore"
          >
            Restore
          </button>
        </div>

        <div class="actions">
          <button class="btnPrimary" :disabled="saving || !canSave" @click="onSave">
            {{ saving ? 'Saving…' : 'Save and return' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue'
import {
  createCarrier,
  updateCarrier,
  softDeleteCarrier,
  restoreCarrier,
} from '../api/carriers'

const props = defineProps({
  open: { type: Boolean, default: false },
  carrier: { type: Object, default: null }, // null => new
})

const emit = defineEmits(['close', 'saved'])

const saving = ref(false)
const error = ref('')

const form = reactive({
  id_carrier: null,
  carrier_name: '',
  usdot_number: '',
  id_drive: '',
  mailing_address: '',
  billing_emails: '',
  latitude: '',
  longitude: '',
  is_deleted: 0,
})

const isNew = computed(() => !form.id_carrier)
const canSave = computed(() => String(form.carrier_name || '').trim().length > 0)

watch(
    () => props.open,
    (v) => {
      if (!v) return
      error.value = ''
      const c = props.carrier

      if (!c) {
        Object.assign(form, {
          id_carrier: null,
          carrier_name: '',
          usdot_number: '',
          id_drive: '',
          mailing_address: '',
          billing_emails: '',
          latitude: '',
          longitude: '',
          is_deleted: 0,
        })
        return
      }

      Object.assign(form, {
        id_carrier: c.id_carrier ?? null,
        carrier_name: c.carrier_name ?? '',
        usdot_number: c.usdot_number ?? '',
        id_drive: c.id_drive ?? '',
        mailing_address: c.mailing_address ?? '',
        billing_emails: c.billing_emails ?? '',
        latitude: c.latitude ?? '',
        longitude: c.longitude ?? '',
        is_deleted: Number(c.is_deleted ?? 0),
      })
    },
    { immediate: true }
)

function payload() {
  return {
    carrier_name: form.carrier_name,
    usdot_number: form.usdot_number || null,
    id_drive: form.id_drive || null,
    mailing_address: form.mailing_address || null,
    billing_emails: form.billing_emails || null,
    latitude: form.latitude === '' ? null : Number(form.latitude),
    longitude: form.longitude === '' ? null : Number(form.longitude),
  }
}

async function onSave() {
  saving.value = true
  error.value = ''
  try {
    const res = isNew.value
        ? await createCarrier(payload())
        : await updateCarrier(form.id_carrier, payload())

    emit('saved', res)
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}

async function onDelete() {
  saving.value = true
  error.value = ''
  try {
    await softDeleteCarrier(form.id_carrier)
    emit('saved')
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}

async function onRestore() {
  saving.value = true
  error.value = ''
  try {
    await restoreCarrier(form.id_carrier)
    emit('saved')
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}
</script>

<style scoped>
.rowSpan {
  margin-top: 10px;
}

.inputSm {
  max-width: 160px; /* fields a bit shorter */
}

/* Billing helper text */
.billingHeader {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  margin-bottom: 6px;
}

.billingHint {
  font-size: 12px;
  color: #777;
}
</style>
