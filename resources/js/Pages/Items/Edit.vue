<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, Link } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import { ref } from "vue";

const props = defineProps({
    item: {
        type: Object,
    },
});

const filePreview = ref(null);
const form = useForm({
    kode: props.item.kode,
    nama: props.item.nama,
    harga: props.item.harga,
    gambar: null,
});

function handleFileUpload(event) {
    const file = event.target.files[0];
    if (!file) return;
    form.gambar = file; // File object
    filePreview.value = URL.createObjectURL(file);
    form.errors.gambar = null;
}

const submitForm = () => {
    form.patch(`/items/${props.item.id}`, {
        forceFormData: true,
        onSuccess: () => {
            console.log("Update berhasil");
        },
        onError: (errors) => {
            console.log("Terjadi error:", errors);
        },
    });
};
</script>

<template>
    <Head title="Edit Item" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Edit Item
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
                                    >Kode Item</label
                                >
                                <input
                                    type="text"
                                    id="kode"
                                    v-model="form.kode"
                                    required
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                />
                            </div>
                            <div class="mb-4">
                                <label
                                    for="nama"
                                    class="block text-gray-700 text-sm font-bold mb-2"
                                    >Nama Item</label
                                >
                                <input
                                    type="text"
                                    id="nama"
                                    v-model="form.nama"
                                    required
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                />
                            </div>
                            <div class="mb-4">
                                <label
                                    for="harga"
                                    class="block text-gray-700 text-sm font-bold mb-2"
                                    >Harga Item</label
                                >
                                <input
                                    type="number"
                                    id="harga"
                                    v-model="form.harga"
                                    required
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                />
                            </div>
                            <div class="mb-4">
                                <label
                                    for="gambar"
                                    class="block text-gray-700 text-sm font-bold mb-2"
                                    >Gambar Item</label
                                >
                                <img
                                    v-if="filePreview"
                                    :src="filePreview"
                                    alt="Gambar Item"
                                    class="w-32 h-32 object-cover rounded"
                                />
                                <img
                                    v-else-if="item.gambar"
                                    :src="`/storage/items/${item.gambar}`"
                                    alt="Gambar Item"
                                    class="w-32 h-32 object-cover rounded"
                                />

                                <input
                                    type="file"
                                    id="gambar"
                                    accept=".jpg, .jpeg, .png"
                                    @change="handleFileUpload"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                />
                            </div>
                             <div class="flex justify-center gap-2">
                                <PrimaryButton type="submit"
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
                                <Link href="/items">
                                    <PrimaryButton
                                        type="button"
                                        class="flex items-center gap-2"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20"
                                            fill="red"
                                            class="size-5"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                        <span>Cancel</span>
                                    </PrimaryButton>
                                </Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
