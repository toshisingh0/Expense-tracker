<script setup>
import { ref } from "vue";
 import { useForm, router } from "@inertiajs/vue3";

  const props = defineProps({leads: Array});

  const editingId = ref(null);
  const form = useForm({name:"" , email:"", phone: "", status:"New", source: "Website", notes:""});


function submit() {
  const done = { onSuccess: () => { form.reset(); editingId.value = null; } };
  if (editingId.value) form.put(`/leads/${editingId.value}`, done);
  else form.post("/leads", done);
}

  function startEdit(lead){
  editingId.value = lead.id;
  form.name = lead.name;
  form.email = lead.email;
  form.phone = lead.phone;
  form.status = lead.status;
  form.source = lead.source;
  form.notes = lead.notes;
  }

  function cancelEdit(){
  editingId.value = null,
  form.reset();
  form.clearErrors();
  }

 function remove(id) {
  if (confirm("Delete karna hai?")) {
    router.delete(`/leads/${id}`, { preserveScroll: true });
  }
}
</script>


<template>
<h2>Leads</h2>
<form @submit.prevent="submit">
<input v-model="form.name" placeholder="Enter your Name">
<p v-if="form.errors.name">{{form.errors.name}}</p>

<input v-model="form.email" placeholder="Enter your email">
<p v-if="form.errors.email">{{form.errors.email}}</p>

<input v-model="form.phone" type="text" maxlength="10" placeholder="Enter your phone">
<p v-if="form.errors.phone">{{form.errors.phone}}</p>

<select v-model="form.status">
<option>New</option>
<option>Contacted</option>
<option>Won</option>
<option>Lost</option>
</select>
<p v-if="form.errors.status">{{form.errors.status}}</p>


<select v-model="form.source">
<option value="">Select source</option>
<option>Website</option>
<option>Call</option>
<option>Referral</option>
</select>
<p v-if="form.errors.source">{{form.errors.source}}</p>


<input v-model="form.notes" placeholder="Enter your notes">
<p v-if="form.errors.notes">{{form.errors.notes}}</p>

<button :disabled="form.processing">{{ form.processing ? "Saving...." : editingId ? "Update" : "Add"}}</button> | 
<button v-if="editingId" type="button" @click="cancelEdit">Cancel</button>
</form>
<ul>
<li v-for="l in leads" :key="l.id">{{l.name}} - {{l.email}} - {{l.phone}} - {{l.status}} - {{l.source}} - {{l.notes}}

<button @click="startEdit(l)">Edit</button> | 
<button @click="remove(l.id)">Delete</button>
</li>


</ul>
</template>