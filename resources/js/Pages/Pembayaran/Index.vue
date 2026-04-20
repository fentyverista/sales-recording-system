<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router, Link } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import { ref } from "vue";
defineProps({
    pembayaran: {
        type: Array,
    },
});

const filter = ref({
    start: "",
    end: "",
});

const formatDate = (isoDate) => {
    if (!isoDate) return "";
    return new Intl.DateTimeFormat("id-ID", {
        year: "numeric",
        month: "short",
        day: "2-digit",
    }).format(new Date(isoDate));
};

function applyFilter() {
    router.get(route("pembayaran.index"), {
        start: filter.value.start,
        end: filter.value.end,
    });
}

function confirmDelete(id) {
    //console.log();
    if (confirm("Yakin ingin menghapus data?")) {
        router.delete(`/pembayaran/${id}`, {
            onSuccess: () => {
                console.log("Data berhasil dihapus");
            },
            onError: (errors) => {
                console.error("Gagal menghapus data:", errors);
            },
        });
    }
}

function formatRupiah(value) {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 2,
    }).format(value);
}
</script>

<template>
    <Head title="Pembayaran" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Pembayaran
            </h2>
        </template>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex w-full justify-between mt-4">
                            <div class="flex flex-wrap gap-3 mb-6 items-end">
                                <div>
                                    <label class="block mb-1 font-semibold"
                                        >Tanggal Mulai</label
                                    >
                                    <input
                                        type="date"
                                        v-model="filter.start"
                                        class="border rounded px-3 py-2"
                                    />
                                </div>
                                <div>
                                    <label class="block mb-1 font-semibold"
                                        >Tanggal Selesai</label
                                    >
                                    <input
                                        type="date"
                                        v-model="filter.end"
                                        class="border rounded px-3 py-2"
                                    />
                                </div>
                                <button
                                    @click="applyFilter"
                                    class="bg-cyan-700 text-white px-4 py-2 rounded hover:bg-cyan-600 transition"
                                >
                                    Filter
                                </button>
                                <Link href="/pembayaran/create">
                                    <PrimaryButton>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                            class="size-5"
                                        >
                                            <path
                                                d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"
                                            />
                                        </svg>
                                        <p>Create</p>
                                    </PrimaryButton></Link
                                >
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
                                    <th class="border px-4 py-2">Kode</th>
                                    <th class="border px-4 py-2">
                                        Tanggal Bayar
                                    </th>
                                    <th class="border px-4 py-2">
                                        Nominal Bayar
                                    </th>
                                    <th class="border px-4 py-2">
                                        Kode Penjualan
                                    </th>
                                    <th class="border px-4 py-2">Created At</th>
                                    <th class="border px-4 py-2">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(item, index) in pembayaran"
                                    :key="index"
                                >
                                    <td class="border px-4 py-2 text-center">
                                        {{ ++index }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ item.kode }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ item.tgl_bayar }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ formatRupiah(item.nominal) }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ item.penjualan.kodePenjualan }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ formatDate(item.created_at) }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        <div class="flex justify-center gap-2">
                                            <Link
                                                href="#"
                                                class="inline-flex items-center justify-center rounded-md bg-fuchsia-700 p-2 hover:bg-fuchsia-900"
                                                ><svg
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
                                                        d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"
                                                    />
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"
                                                    />
                                                </svg>
                                            </Link>
                                            <Link
                                                :href="`/pembayaran/${item.id}/edit`"
                                                class="inline-flex items-center justify-center rounded-md bg-blue-700 p-2 hover:bg-blue-900"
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
                                                href="#"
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
