<template>
<div id="layout-wrapper">
<Topbar/>
 <Sidebar/>
<div class="vertical-overlay"></div>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col">
                        <div class="h-100">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Liste des utilisateurs</h4>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i> Action
                                                </button>
                                                <button 
                                                    type="button" 
                                                    class="btn btn-primary" 
                                                    @click="openModal">
                                                    Nouveau utilisateur
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive table-card">
                                                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">ID</th>
                                                            <th scope="col">ROLE</th>
                                                            <th scope="col">GUARD</th>
                                                            <th scope="col">DATE DE CREATION</th>
                                                            <th scope="col">ACTION</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="row in roles" :key="row.id">
                                                            <td>{{ row.id }}</td>
                                                            <td>{{ row.name }}</td>
                                                            <td>{{ row.guard_name }}</td>
                                                            <td>{{ row.created_at }}</td>
                                                            <td>
                                                                <span class="badge badge-soft-success">{{ row.statut_id }}</span>
                                                            </td>
                                                           
                                                        </tr><!-- end tr -->
                                                    </tbody><!-- end tbody -->
                                                </table><!-- end table -->
                                            </div>
                                        </div>
                                    </div> <!-- .card-->
                                </div> <!-- .col-->
                            </div> <!-- end row-->
                        </div> <!-- end .h-100-->
                    </div>
                </div>
            </div>
        </div>
        
        
            <div class="modal fade" id="modal_demo" tabindex="-1" aria-labelledby="modal_demo_label" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal_demo_label">Nouveau role</h5>
                    <button type="button" class="btn-close" aria-label="Close" @click="closeModal"></button>
                </div>
                <div class="modal-body">
                    <form v-on:submit.prevent="saveRole">
                    <div class="row">
                        <div class="col-xl-6 mb-3">
                        <label for="name" class="form-label">Nom du Role <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name"
                        placeholder="Nom du role" required
                        v-model="form.name">
                    </div>
                    <div class="col-xl-6 mb-3">
                        <label for="guard_name" class="form-label">Guard Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="guard_name"
                        placeholder="web" required
                        v-model="form.guard_name">
                    </div>
                    </div>
                    <div class="py-2">
                    <label for="type" class="form-label">permissions <span class="text-danger">*</span></label> 
                       <div class="row">
                        <div v-for="permission in permissions" :key="permission.id" class="form-check form-check-warning mb-3 col-xl-3">
                        <input class="form-check-input" type="checkbox" v-bind:id="permission.id"
                        v-bind:value="permission.id" v-model="form.permission"
                        :checked="role ? role.hasPermissionTo(permission) : false"
                        :add-hidden-value="false">
                        <label class="form-check-label" v-bind:for="permission.id"
                        >
                        {{ permission.name }}
                        </label>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-danger" @click="closeModal">Fermer</button>
                    <button type="submit" class="btn btn-success">Enregistrer</button>
                </div>
                    </form>
                </div>
                
                </div>
            </div>
            </div>
         <Footer/>
    </div>
</div>
</template>
<script setup>
import Topbar from "../../../components/layouts/Topbar.vue";
import Sidebar from "../../../components/layouts/Sidebar.vue";
//import Notification from "../../components/layouts/Notification.vue";
import Footer from "../../../components/layouts/Footer.vue"
import { reactive, onMounted } from 'vue'
import useRoles  from '../../../composables/roles'
import usePermissions  from '../../../composables/permissions'
const state = reactive({
    modal_demo: null,
})

const form = reactive({
    name: '',
    guard_name:'',
    permission:[],
})
const { permissions, getPermissions } = usePermissions()
const { errors, roles, getRoles, storeRole } = useRoles()

onMounted(getPermissions)
onMounted(getRoles)

const saveRole = async () => {
    await storeRole({ ...form});  
}  

onMounted(() => {
    state.modal_demo = new bootstrap.Modal('#modal_demo', {})
})

function openModal()
{
    state.modal_demo.show()
}

function closeModal()
{
    state.modal_demo.hide()
}

const role = {
      hasPermissionTo(permission) {
        return true
      }
    }

function ucfirst(string) {
    return string.charAt(0).toUpperCase() + string.slice(1)
}

</script>
