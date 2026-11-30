<script setup>
import { ref, watch } from "vue";
import { useForm, router } from "@inertiajs/vue3";

const props = defineProps({ expenses: Array, total: [Number, String], filters: Object });

const categories = ["Food", "Travel", "Bills", "Shopping", "Other"];
const today = () => new Date().toISOString().slice(0, 10);

/* Add + Edit ek hi form */
const editingId = ref(null);
const form = useForm({ title: "", amount: "", category: "Food", spent_on: today() });

function submit() {
  const done = { onSuccess: () => { form.reset(); editingId.value = null; } };
  if (editingId.value) form.put(`/expenses/${editingId.value}`, done);
  else form.post("/expenses", done);
}

function startEdit(e) {
  editingId.value = e.id;
  form.title = e.title;
  form.amount = e.amount;
  form.category = e.category;
  form.spent_on = e.spent_on;
}

function cancelEdit() {
  editingId.value = null;
  form.reset();
  form.clearErrors();
}

function remove(id) {
  if (confirm("Delete karna hai?")) {
    router.delete(`/expenses/${id}`, { preserveScroll: true });
  }
}

/* Filters */
const category = ref(props.filters?.category ?? "");
const month = ref(props.filters?.month ?? "");

watch([category, month], () => {
  router.get("/expenses", { category: category.value, month: month.value },
    { preserveState: true, replace: true });
});
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-6 p-6">
    <!-- Form -->
    <form @submit.prevent="submit" class="grid gap-3 rounded-xl border bg-white p-4 text-gray-900 sm:grid-cols-2">
      <h2 class="font-semibold sm:col-span-2">
        {{ editingId ? "Edit Expense" : "Add Expense" }}
      </h2>

      <div>
        <input v-model="form.title" placeholder="Title"
          class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
        <p v-if="form.errors.title" class="mt-1 text-xs text-red-600">{{ form.errors.title }}</p>
      </div>

      <div>
        <input v-model="form.amount" type="number" step="0.01" placeholder="Amount"
          class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
        <p v-if="form.errors.amount" class="mt-1 text-xs text-red-600">{{ form.errors.amount }}</p>
      </div>

      <select v-model="form.category"
        class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900">
        <option v-for="c in categories" :key="c">{{ c }}</option>
      </select>

      <div>
        <input v-model="form.spent_on" type="date"
          class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900">
        <p v-if="form.errors.spent_on" class="mt-1 text-xs text-red-600">{{ form.errors.spent_on }}</p>
      </div>

      <div class="flex gap-2 sm:col-span-2">
        <button :disabled="form.processing"
          class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50">
          {{ form.processing ? "Saving..." : editingId ? "Update" : "Add" }}
        </button>
        <button v-if="editingId" type="button" @click="cancelEdit"
          class="rounded-lg border px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
          Cancel
        </button>
      </div>
    </form>

    <!-- Filters + Total -->
    <div class="flex flex-wrap items-center gap-3">
      <select v-model="category" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900">
        <option value="">All categories</option>
        <option v-for="c in categories" :key="c">{{ c }}</option>
      </select>
      <input v-model="month" type="month"
        class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900">
      <p class="ml-auto text-lg font-semibold">Total: ₹{{ Number(total).toFixed(2) }}</p>
    </div>

    <!-- Table -->
    <p v-if="expenses.length === 0" class="text-sm text-gray-500">Koi expense nahi mila</p>
    <table v-else class="w-full overflow-hidden rounded-xl border bg-white text-left text-sm text-gray-900">
      <thead class="bg-gray-50 text-gray-600">
        <tr>
          <th class="p-3">Date</th><th class="p-3">Title</th>
          <th class="p-3">Category</th><th class="p-3 text-right">Amount</th><th class="p-3"></th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="e in expenses" :key="e.id" class="border-t">
          <td class="p-3">{{ e.spent_on }}</td>
          <td class="p-3">{{ e.title }}</td>
          <td class="p-3">{{ e.category }}</td>
          <td class="p-3 text-right">₹{{ e.amount }}</td>
          <td class="space-x-2 p-3 text-right">
            <button @click="startEdit(e)" class="text-indigo-600 hover:underline">Edit</button>
            <button @click="remove(e.id)" class="text-red-600 hover:underline">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>