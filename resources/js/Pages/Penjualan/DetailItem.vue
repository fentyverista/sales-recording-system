<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router, Link } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
    items: {
        type: Object,
    },
    penjualan: {
        type: Object,
    },
    penjualanItem: {
        type: Object,
    },
    totalHarga: {
        type: Number,
    },
});

const statusClass = (status) => {
    switch (status) {
        case 1:
            return "bg-green-100 text-green-700";
        case 0:
            return "bg-gray-100 text-red-700";
        case 2:
            return "bg-red-100 text-gray-700";
        default:
            return "";
    }
};

const statusView = (status) => {
    switch (status) {
        case 1:
            return "Lunas";
        case 2:
            return "Partial";
        case 0:
            return "Belum Lunas";
        default:
            return "";
    }
};

function formatRupiah(value) {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 2,
    }).format(value);
}

function confirmDelete(id, status) {
    console.log(status);
    if (status > 0) {
        alert("Penjualan Sudah Lunas!");
    } else {
        if (confirm("Yakin ingin menghapus data?")) {
            router.delete(`/penjualan/${id}`, {
                onSuccess: () => {
                    console.log("Data berhasil dihapus");
                },
                onError: (errors) => {
                    console.error("Gagal menghapus data:", errors);
                },
            });
        }
    }
}

function confirmEdit(id, status) {
    //console.log(id);
    const stat = Number(status);
    if (stat > 0) {
        alert("Penjualan Sudah Lunas!");
    } else {
        router.get(`/penjualan/${id}/item`);
    }
}
</script>

<template>
    <Head title="Penjualan" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Detail Penjualan
            </h2>
        </template>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="bg-white p-6 rounded-lg shadow space-y-4">
                            <Link href="/penjualan">
                                <PrimaryButton>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke-width="1.5"
                                        stroke="white"
                                        class="size-6"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3"
                                        />
                                    </svg> </PrimaryButton
                            ></Link>
                            <div class="flex justify-between border-b pb-2">
                                <span class="font-semibold text-gray-700"
                                    >Kode</span
                                >
                                <span class="text-gray-900">{{
                                    props.penjualan.kode
                                }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="font-semibold text-gray-700"
                                    >Status</span
                                >
                                <span
                                    :class="statusClass(props.penjualan.status)"
                                >
                                    {{ statusView(props.penjualan.status) }}
                                </span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="font-semibold text-gray-700"
                                    >Total Harga</span
                                >
                                <span class="text-gray-900">{{
                                    formatRupiah(props.totalHarga)
                                }}</span>
                            </div>
                        </div>
                        <div
                            v-if="$page.props.flash.success"
                            class="bg-green-100 border border-green-400 text-gray-800 m-2 px-4 py-3 rounded relative"
                            role="alert"
                        >
                            {{ $page.props.flash.success }}
                        </div>
                        <table class="table-auto w-full mt-4">
                            <thead>
                                <tr>
                                    <th class="border px-4 py-2">No</th>
                                    <th class="border px-4 py-2">Nama Item</th>
                                    <th class="border px-4 py-2">Harga</th>
                                    <th class="border px-4 py-2">QTY</th>
                                    <th class="border px-4 py-2">
                                        Total Harga
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(item, index) in penjualanItem"
                                    :key="index"
                                >
                                    <td class="border px-4 py-2 text-center">
                                        {{ ++index }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ item.item.namaItem }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ formatRupiah(item.item.hargaItem) }}
                                    </td>
                                    <td class="border px-4 py-2 text-center">
                                        {{ item.qty }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{
                                            formatRupiah(
                                                item.item.hargaItem * item.qty
                                            )
                                        }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
