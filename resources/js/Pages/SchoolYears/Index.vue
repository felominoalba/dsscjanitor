<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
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

const nowLocal = formatDateTimeLocal(new Date())

defineProps({
    schoolyears: Object,
})

const selectedId = ref(null)

const form = useForm({
    schoolyear: '',
    descriptions: '',
    entrydate: nowLocal,
    active: '1',
})

function submit() {
    if (selectedId.value) {
        form.put(route('schoolyears.update', selectedId.value), {
            onSuccess: () => resetForm(),
        })
    } else {
        form.post(route('schoolyears.store'), {
            onSuccess: () => resetForm(true),
        })
    }
}

function resetForm(keepNow = false) {
    selectedId.value = null
    form.reset('schoolyear', 'descriptions')
    form.entrydate = keepNow ? formatDateTimeLocal(new Date()) : nowLocal
    form.active = '1'
}

function selectRow(item) {
    selectedId.value = item.id
    form.schoolyear = item.schoolyear || ''
    form.descriptions = item.descriptions || ''
    form.entrydate = toLocalInput(item.entrydate) || nowLocal
    form.active = item.active ?? '1'
}
</script>

<template>
    <Head title="school years" />

    <AppLayout>
        <div class="mx-auto w-full max-w-7xl space-y-6">
            <div class="flex gap-4">
                <div class="grow">
                    <h1 class="page-title">School Years</h1>
                </div>
            </div>

            <form class="card p-6 space-y-4" @submit.prevent="submit">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <InputLabel value="School Year" for="schoolyear" />
                        <TextInput id="schoolyear" v-model="form.schoolyear" class="w-full" required />
                        <InputError :message="form.errors.schoolyear" />
                    </div>
                    <div>
                        <InputLabel value="Entry Date" for="entrydate" />
                        <input id="entrydate" type="datetime-local" v-model="form.entrydate" class="input w-full" />
                        <InputError :message="form.errors.entrydate" />
                    </div>
                </div>
                <div>
                    <InputLabel value="Description" for="descriptions" />
                    <TextareaInput id="descriptions" v-model="form.descriptions" class="w-full" rows="3" />
                    <InputError :message="form.errors.descriptions" />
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
                                <th>School Year</th>
                                <th>Description</th>
                                <th>Entry Date</th>
                                <th>Active</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in schoolyears.data" :key="item.id" class="cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-700/40" @click="selectRow(item)">
                                <td>{{ item.schoolyear }}</td>
                                <td>{{ item.descriptions }}</td>
                                <td>{{ item.entrydate }}</td>
                                <td>{{ item.active }}</td>
                                <td>{{ item.user?.name ?? '' }}</td>
                            </tr>
                            <tr v-if="!schoolyears.data.length">
                                <td colspan="5" class="text-center py-6 text-zinc-500">No school years found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
