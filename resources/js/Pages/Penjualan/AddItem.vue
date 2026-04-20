<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import { ref } from "vue";

const props = defineProps({
    items: {
        type: Object,
    },
    penjualanId: {
        type: String,
    },
});

const form = useForm({
    penjualan_id: props.penjualanId,
    item_id: "",
    qty: "",
});

function formatRupiah(value) {
    const number = Number(value) || 0;
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 2,
    }).format(number);
}

function onItemChange() {
    const hargaItem = props.items.find((i) => i.id === form.item_id);
    form.harga = hargaItem ? hargaItem.harga : "";
}

const submitForm = () => {
    //console.log(props.penjualanId);
    form.post(`/penjualan/${props.penjualanId}/additem`, {
        forceFormData: true,
    });
};
</script>

<template>
    <Head title="Add Item Penjualan" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Add Item Penjualan
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="align-items p-6 text-gray-900">
                        <form @submit.prevent="submitForm">
                            <div class="mb-4">
                                <label
                                    for="penjualan_id"
                                    class="block mb-2"
                                ></label>
                                <input
                                    type="number"
                                    id="penjualan_id"
                                    v-model="form.penjualan_id"
                                    required
                                    hidden
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                />
                            </div>
                            <div class="mb-4">
                                <label for="item_id" class="block mb-2"
                                    >Pilih Item</label
                                >
                                <select
                                    v-model="form.item_id"
                                    @change="onItemChange"
                                    class="border rounded p-2 mb-4 w-full"
                                >
                                    <option disabled value="">
                                        -- pilih item --
                                    </option>
                                    <option
                                        v-for="item in items"
                                        :key="item.id"
                                        :value="item.id"
                                    >
                                        {{ item.nama }}
                                    </option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label
                                    for="harga"
                                    class="block text-gray-700 text-sm font-bold mb-2"
                                    >Harga Item</label
                                >
                                <span class="text-gray-800">{{
                                    formatRupiah(form.harga)
                                }}</span>
                            </div>
                            <div class="mb-4">
                                <label
                                    for="qty"
                                    class="block text-gray-700 text-sm font-bold mb-2"
                                    >QTY</label
                                >
                                <input
                                    type="number"
                                    id="qty"
                                    v-model="form.qty"
                                    required
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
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
                                    <span>Save</span>
                                </PrimaryButton>
                                <Link
                                    :href="`/penjualan/${props.penjualanId}/item`"
                                >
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
