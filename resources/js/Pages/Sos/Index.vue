<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import { InputLabel, InputError, TextInput, TextareaInput } from '@/Components/Forms'

function formatDateTimeLocal(date) {
    const pad = (n) => String(n).padStart(2, '0')
    const yyyy = date.getFullYear()
    const mm = pad(date.getMonth() + 1)
    const dd = pad(date.getDate())
    const hh = pad(date.getHours())
    const mi = pad(date.getMinutes())
    return `${yyyy}-${mm}-${dd}T${hh}:${mi}`
}

function toLocalInput(value) {
    if (!value) return ''
    const d = new Date(value)
    if (isNaN(d.getTime())) return ''
    return formatDateTimeLocal(d)
}

const props = defineProps({
    sos: Object,
    nextSoNumber: String,
})

const nowLocal = formatDateTimeLocal(new Date())

const selectedId = ref(null)

const form = useForm({
    so_number: props.nextSoNumber,
    sodescriptions: '',
    entrydate: nowLocal,
    active: '1',
})

watch(
    () => props.nextSoNumber,
    (value) => {
        if (!selectedId.value) {
            form.so_number = value
        }
    }
)

function submit() {
    if (selectedId.value) {
        form.put(route('sos.update', selectedId.value), {
            onSuccess: () => resetForm(),
        })
    } else {
        form.post(route('sos.store'), {
            onSuccess: () => resetForm(true),
        })
    }
}

function resetForm(keepNow = false) {
    selectedId.value = null
    form.reset('sodescriptions')
    form.so_number = props.nextSoNumber
    form.entrydate = keepNow ? formatDateTimeLocal(new Date()) : nowLocal
    form.active = '1'
}

function selectRow(item) {
    selectedId.value = item.id
    form.so_number = item.so_number || ''
    form.sodescriptions = item.sodescriptions || ''
    form.entrydate = toLocalInput(item.entrydate) || nowLocal
    form.active = item.active ?? '1'
}
</script>

<template>
    <Head title="special orders" />

    <AppLayout>
        <div class="mx-auto w-full max-w-7xl space-y-6">
            <div class="flex gap-4">
                <div class="grow">
                    <h1 class="page-title">Special Orders</h1>
                </div>
            </div>

            <form class="card p-6 space-y-4" @submit.prevent="submit">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <InputLabel value="SO Number" for="so_number" />
                        <TextInput id="so_number" v-model="form.so_number" class="w-full" readonly />
                        <InputError :message="form.errors.so_number" />
                    </div>
                    <div>
                        <InputLabel value="Entry Date" for="entrydate" />
                        <input id="entrydate" type="datetime-local" v-model="form.entrydate" class="input w-full" />
                        <InputError :message="form.errors.entrydate" />
                    </div>
                </div>
                <div>
                    <InputLabel value="Description (Maximum 1000 words)" for="sodescriptions" />
                    <TextareaInput id="sodescriptions" v-model="form.sodescriptions" class="w-full" rows="8" />
                    <InputError :message="form.errors.sodescriptions" />
                </div>
                <div class="flex items-center gap-3">
                    <InputLabel value="Active" for="active" />
                    <select id="active" v-model="form.active" class="input">
                        <option value="1">1</option>
                        <option value="0">0</option>
                    </select>
                    <div class="grow"></div>
                    <button type="button" v-if="selectedId" class="btn" @click="resetForm()">
                        <i class="ri-close-line"></i>
                        <span>Cancel</span>
                    </button>
                    <button type="submit" :disabled="form.processing" class="btn btn-primary">
                        <i :class="selectedId ? 'ri-save-line' : 'ri-add-line'"></i>
                        <span>{{ selectedId ? 'Save' : 'Insert' }}</span>
                    </button>
                </div>
            </form>

            <div class="card overflow-hidden">
                <div class="table-wrapperx">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>SO Number</th>
                                <th>Description</th>
                                <th>Entry Date</th>
                                <th>Active</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in sos.data" :key="item.id" class="cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-700/40" @click="selectRow(item)">
                                <td>{{ item.so_number }}</td>
                                <td class="max-w-[40rem] truncate" :title="item.sodescriptions">{{ item.sodescriptions }}</td>
                                <td>{{ item.entrydate }}</td>
                                <td>{{ item.active }}</td>
                                <td>{{ item.user?.name ?? '' }}</td>
                            </tr>
                            <tr v-if="!sos.data.length">
                                <td colspan="5" class="text-center py-6 text-zinc-500">No special orders found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
