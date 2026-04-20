<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router, Link } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
    penjualanItem: {
        type: Array,
    },
    penjualan: {
        type: Object,
    },
});

function formatRupiah(value) {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 2,
    }).format(value);
}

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

function confirmDelete(id) {
    //console.log(id, props.penjualan.id);
    if (confirm("Yakin ingin menghapus data?")) {
        router.delete(`/penjualan/${id}/${props.penjualan.id}/item`, {
            onSuccess: () => {
                console.log("Data berhasil dihapus");
            },
            onError: (errors) => {
                console.error("Gagal menghapus data:", errors);
            },
        });
    }
}
</script>

<template>
    <Head title="Penjualan Items" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Penjualan Items Kode: {{ props.penjualan.kode }}
            </h2>
        </template>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex w-full justify-between mt-4">
                            <Link href="/penjualan">
                                <PrimaryButton>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke-width="1.5"
                                        stroke="white"
                                        class="size-5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3"
                                        />
                                    </svg> </PrimaryButton
                            ></Link>
                            <Link
                                :href="`/penjualan/${props.penjualan.id}/additem`"
                            >
                                <PrimaryButton>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20"
                                        fill="white"
                                        class="size-5"
                                    >
                                        <path
                                            d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"
                                        />
                                    </svg>
                                    <p>Add Item</p>
                                </PrimaryButton>
                            </Link>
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
                                    <th class="border px-4 py-2">Action</th>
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
                                    <td class="border px-4 py-2 text-center">
                                        <div class="flex justify-center gap-2">
                                            <Link
                                                :href="`/penjualan/${item.id}/${props.penjualan.id}/edititem`"
                                                class="inline-flex items-center justify-center rounded-md bg-blue-700 p-2 hover:bg-blue-800"
                                                ><svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="white"
                                                    class="size-6"
                                                >
                                                    <path
                                                        d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z"
                                                    />
                                                    <path
                                                        d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z"
                                                    /></svg
                                            ></Link>
                                            <Link
                                                href=""
                                                @click.prevent="
                                                    confirmDelete(item.id)
                                                "
                                                class="inline-flex items-center justify-center rounded-md bg-red-700 p-2 hover:bg-red-800"
                                                ><svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 24 24"
                                                    fill="white"
                                                    class="size-6"
                                                >
                                                    <path
                                                        d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v.75c0 1.036.84 1.875 1.875 1.875h17.25c1.035 0 1.875-.84 1.875-1.875v-.75C22.5 3.839 21.66 3 20.625 3H3.375Z"
                                                    />
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="m3.087 9 .54 9.176A3 3 0 0 0 6.62 21h10.757a3 3 0 0 0 2.995-2.824L20.913 9H3.087Zm6.133 2.845a.75.75 0 0 1 1.06 0l1.72 1.72 1.72-1.72a.75.75 0 1 1 1.06 1.06l-1.72 1.72 1.72 1.72a.75.75 0 1 1-1.06 1.06L12 15.685l-1.72 1.72a.75.75 0 1 1-1.06-1.06l1.72-1.72-1.72-1.72a.75.75 0 0 1 0-1.06Z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </Link>
                                        </div>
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
