<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router, Link } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import { ref } from "vue";
defineProps({
    penjualan: {
        type: Array,
    },
});

function formatRupiah(value) {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 2,
    }).format(value);
}

const filter = ref({
    start: "",
    end: "",
});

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

const formatDate = (isoDate) => {
    if (!isoDate) return "";
    return new Intl.DateTimeFormat("id-ID", {
        year: "numeric",
        month: "short",
        day: "2-digit",
    }).format(new Date(isoDate));
};

function applyFilter() {
    router.get(route("penjualan.index"), {
        start: filter.value.start,
        end: filter.value.end,
    });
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
                Penjualan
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
                            </div>
                            <Link href="/penjualan/create">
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
                                    <th class="border px-4 py-2 text-center">
                                        No
                                    </th>
                                    <th class="border px-4 py-2">Kode</th>
                                    <th class="border px-4 py-2">
                                        Total Price
                                    </th>
                                    <th class="border px-4 py-2">Status</th>
                                    <th class="border px-4 py-2">Created At</th>
                                    <th class="border px-4 py-2">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(item, index) in penjualan"
                                    :key="index"
                                >
                                    <td class="border px-4 py-2">
                                        {{ ++index }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ item.kode }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ formatRupiah(item.total) }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        <p v-if="item.status > 0">Lunas</p>
                                        <p v-else-if="item.status == 2">
                                            Partial
                                        </p>
                                        <p v-else>Belum Lunas</p>
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ formatDate(item.created_at) }}
                                    </td>
                                    <td class="border px-4 py-2 text-center">
                                        <div class="flex justify-center gap-2">
                                            <Link
                                                :href="`/penjualan/${item.id}/detailitem`"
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
                                                </svg> </Link
                                            ><Link
                                                href="#"
                                                @click.prevent="
                                                    confirmEdit(
                                                        item.id,
                                                        item.status
                                                    )
                                                "
                                                class="inline-flex items-center justify-center rounded-md bg-amber-700 p-2 hover:bg-amber-800"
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
                                                        d="m7.875 14.25 1.214 1.942a2.25 2.25 0 0 0 1.908 1.058h2.006c.776 0 1.497-.4 1.908-1.058l1.214-1.942M2.41 9h4.636a2.25 2.25 0 0 1 1.872 1.002l.164.246a2.25 2.25 0 0 0 1.872 1.002h2.092a2.25 2.25 0 0 0 1.872-1.002l.164-.246A2.25 2.25 0 0 1 16.954 9h4.636M2.41 9a2.25 2.25 0 0 0-.16.832V12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 12V9.832c0-.287-.055-.57-.16-.832M2.41 9a2.25 2.25 0 0 1 .382-.632l3.285-3.832a2.25 2.25 0 0 1 1.708-.786h8.43c.657 0 1.281.287 1.709.786l3.284 3.832c.163.19.291.404.382.632M4.5 20.25h15A2.25 2.25 0 0 0 21.75 18v-2.625c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125V18a2.25 2.25 0 0 0 2.25 2.25Z"
                                                    />
                                                </svg>
                                            </Link>
                                            <Link
                                                href="#"
                                                @click.prevent="
                                                    confirmDelete(
                                                        item.id,
                                                        item.status
                                                    )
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
