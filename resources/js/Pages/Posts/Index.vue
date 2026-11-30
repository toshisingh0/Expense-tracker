<script setup>
import { ref } from "vue";
import { useForm, router } from "@inertiajs/vue3";

defineProps({posts: Array});

const editingId = ref(null);
const form = useForm({title: ""});

function submit(){
	const done = {onSuccess: () =>{
	form.reset();
	editingId.value = null;
	},
	};
	if (editingId.value) form.put(`/posts/${editingId.value}`, done);
    else form.post("/posts", done);
}

function startEdit(post){
	editingId.value = post.id;
	form.title = post.title;
}

function cancleEdit(){
	editingId.value = null;
	form.reset();
	form.clearErrors();
}

function remove(id){
	if(confirm("Are you sure")){
	router.delete(`/posts/${id}`,{preserveScroll: true});
	}
}
</script>

<template>
<h2>Create Post</h2>

<form @submit.prevent="submit">

<input v-model="form.title" placeholder="Enter the Title">
<p v-if="form.errors.title">{{form.errors.title}}</p>

<button :disabled="form.processing">{{editingId ? "Update" : "Add" }}</button>
<button v-if="editingId" type="button" @click="cancleEdit">Cancle</button>

</form>
 <ul>
      <li v-for="p in posts" :key="p.id" class="flex items-center justify-between border-b py-2">
        <span>{{ p.title }}</span>
        <button @click="startEdit(p)" class="text-sm text-indigo-400 hover:underline">Edit</button>
        <button @click="remove(p.id)" class="text-sm text-indigo-400 hover:underline">Delete</button>

      </li>
    </ul>
</template>