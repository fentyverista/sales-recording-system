<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, Link } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import { onMounted, ref, watch } from "vue";

const props = defineProps({
    pembayaran: {
        type: Object,
    },
    penjualan: {
        type: Object,
    },
});

const form = useForm({
    kode: props.pembayaran.kode,
    tglBayar: props.pembayaran.tgl_bayar,
    nominal: props.pembayaran.nominal,
    penjualan_id: props.pembayaran.penjualan_id,
});

function formatRupiah(value) {
    const number = Number(value) || 0;
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 2,
    }).format(number);
}

function updateHarga() {
    const totalPrice = props.penjualan.find((p) => p.id === form.penjualan_id);
    form.totalPrice = totalPrice ? totalPrice.total : "";
}

onMounted(() => {
    updateHarga();
});

watch(
    () => form.penjualan_id,
    () => {
        updateHarga();
    }
);

const submitForm = () => {
    //console.log(form.kode);
    form.patch(`/pembayaran/${props.pembayaran.id}`, {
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
    <Head title="Edit pembayaran" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Edit pembayaran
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
                                    >Kode pembayaran</label
                                >
                                <input
                                    type="text"
                                    id="kode"
                                    v-model="form.kode"
                                    required
                                    readonly
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                />
                            </div>
                            <div class="mb-4">
                                <label
                                    for="tglBayar"
                                    class="block text-gray-700 text-sm font-bold mb-2"
                                    >Tanggal Bayar</label
                                >
                                <input
                                    type="date"
                                    id="tglBayar"
                                    v-model="form.tglBayar"
                                    required
                                    w-full
                                    px-3
                                    py-2
                                    rounded-lg
                                    border
                                    border-gray-300
                                    shadow-sm
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                    focus:border-blue-500
                                    transition-all
                                    bg-white
                                />
                            </div>
                            <div class="mb-4">
                                <label for="penjualan_id" class="block mb-2"
                                    >Pilih Penjualan</label
                                >
                                <select
                                    v-model="form.penjualan_id"
                                    @change="onItemChange"
                                    disabled
                                    class="border rounded p-2 mb-4 w-full"
                                >
                                    <option disabled value="">
                                        -- pilih Penjualan --
                                    </option>
                                    <option
                                        v-for="item in penjualan"
                                        :key="item.id"
                                        :value="item.id"
                                    >
                                        {{ item.kode }}
                                    </option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label
                                    for="totalPrice"
                                    class="block text-gray-700 text-sm font-bold mb-2"
                                    >Total Price</label
                                >
                                <span class="text-gray-800">{{
                                    formatRupiah(form.totalPrice)
                                }}</span>
                            </div>
                            <div class="mb-4">
                                <label
                                    for="nominal"
                                    class="block text-gray-700 text-sm font-bold mb-2"
                                    >Nominal Bayar</label
                                >
                                <span class="text-gray-800">{{
                                    formatRupiah(form.nominal)
                                }}</span>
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
                                <Link href="/pembayaran">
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
