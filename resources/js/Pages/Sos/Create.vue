<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { InputLabel, InputError, TextInput, TextareaInput } from '@/Components/Forms'

const form = useForm({
    soname: '',
    sodescriptions: '',
    entrydate: '',
    active: '1',
})

function submit() {
    form.post(route('sos.store'))
}
</script>

<template>
    <Head title="create special order" />

    <AppLayout>
        <div class="mx-auto w-full max-w-3xl space-y-6">
            <div class="flex gap-4">
                <div class="grow">
                    <h1 class="page-title">Create Special Order</h1>
                </div>
                <div>
                    <Link :href="route('sos.index')" class="btn btn-link">
                        <i class="ri-arrow-left-line"></i>
                        Back
                    </Link>
                </div>
            </div>

            <form class="card p-6 space-y-4" @submit.prevent="submit">
                <div>
                    <InputLabel value="Name" for="soname" />
                    <TextInput id="soname" v-model="form.soname" class="w-full" required />
                    <InputError :message="form.errors.soname" />
                </div>

                <div>
                    <InputLabel value="Description" for="sodescriptions" />
                    <TextareaInput id="sodescriptions" v-model="form.sodescriptions" class="w-full" rows="3" />
                    <InputError :message="form.errors.sodescriptions" />
                </div>

                <div>
                    <InputLabel value="Entry Date" for="entrydate" />
                    <input id="entrydate" type="datetime-local" v-model="form.entrydate" class="input" />
                    <InputError :message="form.errors.entrydate" />
                </div>

                <div>
                    <InputLabel value="Active" for="active" />
                    <select id="active" v-model="form.active" class="input">
                        <option value="1">1</option>
                        <option value="0">0</option>
                    </select>
                    <InputError :message="form.errors.active" />
                </div>

                <div class="flex justify-end">
                    <button type="submit" :disabled="form.processing" class="btn btn-primary">
                        <i class="ri-save-line"></i>
                        <span>Save</span>
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
