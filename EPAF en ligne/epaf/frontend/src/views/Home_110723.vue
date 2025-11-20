<template>
<body data-bs-spy="scroll" data-bs-target="#navbar-example">
    <div class="layout-wrapper">
        <NavbarVue/>
        <section class="section pb-0" >
            <div class="container">
                <div class="row justify-content-center">
                        <div class="text-center mt-lg-5 pt-5">
                            <h1 class="display-6 fw-semibold mb-3 lh-base">BIENVENUE SUR LA PLATEFORME ELECTRONIQUE <span class="text-success"> E-PAFGUOT</span></h1>
                        </div>
                            <div class="col-lg-12 col-sm-12 m-0 bgtransparent p-lg-5">
                                <div class="d-flex justify-content-between">
                                    <div class="col-lg-4 col-sm-4 block m-0">
                                        <h5>
                                       
                                        S'inscrire
                                        </h5>
                                        <p>Le contrat d’assurance faculté est une assurance qui porte sur les marchandises transportées. Si le transporteur doit s’assurer, sa responsabilité et la couverture de son assurance peuvent être dégagées. Il convient donc pour un chargeur d’assurer le fret qu’il a confié au transporteur. Lorsque l’assuré transporte ses propres marchandises, on parle d’une police d’assurance pour propre compte. L’assurance prend généralement effet à la sortie des entrepôts de l’expéditeur jusqu’à l’entrée dans l’entrepôt du destinataire. L’assurance peut porter sur différents risques comme un accident, un incendie, un vol, mais aussi une destruction liée à la guerre, aux émeutes, aux grèves… </p>
                                    </div>
                                    <div class="col-lg-4 col-sm-4 block m-0 mx-2">
                                        <h5>
                                       
                                        Faire une demande
                                        </h5>
                                        <p>Le contrat d’assurance faculté est une assurance qui porte sur les marchandises transportées. Si le transporteur doit s’assurer, sa responsabilité et la couverture de son assurance peuvent être dégagées. Il convient donc pour un chargeur d’assurer le fret qu’il a confié au transporteur. Lorsque l’assuré transporte ses propres marchandises, on parle d’une police d’assurance pour propre compte. L’assurance prend généralement effet à la sortie des entrepôts de l’expéditeur jusqu’à l’entrée dans l’entrepôt du destinataire. L’assurance peut porter sur différents risques comme un accident, un incendie, un vol, mais aussi une destruction liée à la guerre, aux émeutes, aux grèves… </p>
                                    </div>
                                    <div class="col-lg-4 col-sm-4 block m-0">
                                        <h5>
                                       
                                        Faire une demande
                                        </h5>
                                        <p>Le contrat d’assurance faculté est une assurance qui porte sur les marchandises transportées. Si le transporteur doit s’assurer, sa responsabilité et la couverture de son assurance peuvent être dégagées. Il convient donc pour un chargeur d’assurer le fret qu’il a confié au transporteur. Lorsque l’assuré transporte ses propres marchandises, on parle d’une police d’assurance pour propre compte. L’assurance prend généralement effet à la sortie des entrepôts de l’expéditeur jusqu’à l’entrée dans l’entrepôt du destinataire. L’assurance peut porter sur différents risques comme un accident, un incendie, un vol, mais aussi une destruction liée à la guerre, aux émeutes, aux grèves… </p>
                                    </div>
                                    </div>
                            </div>
                            </div>
                   
                </div>      
        </section>
        <FrontFooterVue/>
    </div>
</body>
</template>

<script setup>
import NavbarVue from '../components/layouts/front/Navbar.vue';
import FrontFooterVue from '../components/layouts/front/FrontFooter.vue';

</script>

<style scoped>

.body {
      margin: 0;
      padding: 0;
      background-color: #0D692B;
      background-image: url("/assets/background-image.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }
.container {
  display: flex;
  justify-content: space-between;
}

container {
  overflow: hidden;
}

.box {
  float: left;
  width: 33.33%;
}

.box {
  flex: 1;
    background-color: rgba(87, 86, 86, 0.7);
    margin-bottom: 50px;
    border-radius: 9px;  
    padding-top: 2px;
    padding-bottom: 10px;
    border:solid;
    border-width: 0.5px;
    border-color: #ffff;
}

#bg{

height: 50px;

}

#corps{
    background-position:top;
    background-attachment: fixed;
    background-size: cover;
    background-image: url("assets/black-female-warehouse-worker-inspecting-merchandise-industrial-storage-compartment.jpg");
}
p{
    text-align: center;
}
h5{
    color:rgb(4, 18, 105);
}
#title{
    text-align: center;
    text-size-adjust: 12px;
    margin-top: 100px;
    color: aliceblue; 
    font-weight:bold; 
    font-family :'Trebuchet MS';
   
}
#title1{
    text-align: center;
    font-family :'Trebuchet MS';
 
}
.block{
    background-color: aliceblue;
    border-radius: 8px;  
}

#titre2{
    text-align: center;
}
.bgtransparent{
    background-color: rgba(205,205,205, 0.7);
    margin-bottom: 50px;
    border-radius: 15px;  
    padding-top: 2px;
    padding-bottom: 10px;
    border:solid;
    border-width: 0.5px;
    border-color: #ffff;
  

 
}
#btn{
    background-color:gold;
    border-radius: 6px;
    color:#ffff;
}

#btn1{
    background-color:#0D692B;
    border-radius: 6px;
    color:#ffff;
    
}

#second{
opacity: 1;
}
#pied{
    background-color: aliceblue;
}


</style>