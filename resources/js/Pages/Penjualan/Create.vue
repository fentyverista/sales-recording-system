<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import { ref } from "vue";

const props = defineProps({
    kode: {
        type: Object,
    },
});

const form = useForm({
    kode: props.kode,
    status: 0,
});

const submitForm = () => {
    //console.log(form.kode);
    form.post("/penjualan/create");
};
</script>

<template>
    <Head title="Create Penjualan" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Create Penjualan
            </h2>
        </template>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="align-items p-6 text-gray-900">
                        <form @submit.prevent="submitForm">
                            <div class="mb-4">
                                <label
                                    for="kode"
                                    class="block text-gray-700 text-sm font-bold mb-2"
                                    >Kode</label
                                >
                                <input
                                    type="text"
                                    id="kode"
                                    v-model="form.kode"
                                    readonly
                                    required
                                    class="shadow appearance-none border rounded w-full"
                                />
                            </div>
                            <div class="mb-4">
                                <label
                                    for="status"
                                    class="block text-gray-700 text-sm font-bold mb-2"
                                    >Status</label
                                >
                                <span class="text-gray-800">{{
                                    form.status == 1 ? "Lunas" : "Belum Bayar"
                                }}</span>
                                <input
                                    type="hidden"
                                    id="status"
                                    v-model="form.status"
                                    required
                                    readonly
                                    class="shadow appearance-none border rounded w-full"
                                />
                            </div>
                            <div class="flex justify-center gap-2">
                                <PrimaryButton
                                    type="submit"
                                    class="flex items-center gap-2"
                                    ><svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20"
                                        fill="currentColor"
                                        class="size-5"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M4.25 2A2.25 2.25 0 0 0 2 4.25v11.5A2.25 2.25 0 0 0 4.25 18h11.5A2.25 2.25 0 0 0 18 15.75V4.25A2.25 2.25 0 0 0 15.75 2H4.25ZM6 13.25V3.5h8v9.75a.75.75 0 0 1-1.064.681L10 12.576l-2.936 1.355A.75.75 0 0 1 6 13.25Z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    <span>Save</span></PrimaryButton
                                >
                                <Link href="/penjualan">
                                    <PrimaryButton
                                        type="button"
                                        class="inline-flex items-center gap-2"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                            class="size-5"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                        <span>Cancel</span></PrimaryButton
                                    ></Link
                                >
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
