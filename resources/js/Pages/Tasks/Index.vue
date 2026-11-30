<script setup>
import { ref } from "vue";
import { useForm, router } from "@inertiajs/vue3";

defineProps({tasks: Array});

const editingId = ref(null);
const form = useForm({title: ""});

function submit() {
  const done = {
    onSuccess: () => {
      form.reset();
      editingId.value = null;
    },
  };
  if (editingId.value) form.put(`/tasks/${editingId.value}`, done);
  else form.post("/tasks", done);
}

function startEdit(task){
	editingId.value = task.id;
	form.title = task.title;
}

function cancelEdit(){
	editingId.value = null;
	form.reset();
	form.clearErrors();
}

function remove(id){
	if(confirm("Are you sure")){
	router.delete('/tasks/${id}',{preserveScroll: true});
	}
}


</script>

<template>
<h2>Add Task</h2>
<form @submit.prevent="submit">
<input v-model="form.title" placeholder="Enter the title">
<p v-if="form.errors.title">{{form.errors.title}}</p>

<button :disabled="form.processing">{{ editingId ? "Update" : "Add" }}</button>
<button v-if="editingId" type="button" @click="cancelEdit">Cancle</button>
</form>
   <ul>
      <li v-for="t in tasks" :key="t.id" class="flex items-center  border-b py-2">
        <span>{{ t.title }}</span>
        <button @click="startEdit(t)" class="text-sm text-indigo-400 hover:underline">Edit</button>
        <button @click="remove(t.id)" class="text-sm text-indigo-400 hover:underline">Delete</button>

      </li>
    </ul>
</template>