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
                                <div class="col-xl-12 m-lg-4">
                                         <div class="m-lg-4">
                                            <center>
                                                <h1>404 Non trouvé.</h1>
                                                <h2>La page que vous recherchez n'existe pas.</h2>
                                            </center>
                                        </div>
                                </div> <!-- .col-->
                            </div> <!-- end row-->
                        </div> <!-- end .h-100-->
                    </div>
                </div>
            </div>
        </div>
         <Footer/>
    </div>
</div>
</template>
<script setup>
import Topbar from "../components/layouts/Topbar.vue";
import Sidebar from "../components/layouts/Sidebar.vue";
//import Notification from "../../components/layouts/Notification.vue";
import Footer from "../components/layouts/Footer.vue"
</script>
