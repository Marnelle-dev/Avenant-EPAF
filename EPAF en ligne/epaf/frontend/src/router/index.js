import {
    createRouter,
    createWebHistory
} from "vue-router";
import {
    UserStore
} from '../store/UserStore'
import Dashboard from "../views/dashboard/Dashboard.vue";
import Home from "../views/Home.vue"
import LoginView from "../views/LoginView.vue"
import Login from "../views/auth/Login.vue"
import Register from "../components/Register.vue"
import Sinuppartform from '../components/Signuppartform.vue'
import Prime from '../views/primes/Prime.vue'
import Cotation from '../views/primes/PrimeCotation.vue'
import CreatePrime from '../views/primes/CreatePrime.vue'
import Assureform from '../components/Assureform.vue'
import Inscription from '../views/inscriptions/Inscription.vue'
import Partenaire from '../views/partenaires/Partenaire.vue'
import PartenaireShow from '../views/partenaires/PartenaireShow.vue'
import CreatePartenaire from '../views/partenaires/CreatePartenaire.vue'
import Assure from '../views/importateurs/Assure.vue'
import AssureShow from '../views/importateurs/AssureShow.vue'
import AssureEdit from '../views/importateurs/AssureEdit.vue';
import Contrat from '../views/contrats/Contrat.vue';
import ContratEdit from '../views/contrats/ContratEdit.vue';
import ContratPartenaire from '../views/contrats/ContratPartenaire.vue';
import ContratShow from '../views/contrats/ContratShow.vue';
const Amendement = () => import('../views/amendements/Amendement.vue');
const CreateAmendement = () => import('../views/amendements/CreateAmendement.vue');
const AmendementShow = () => import('../views/amendements/AmendementShow.vue');
const AvisAmendement = () => import('../views/amendements/AvisAmendement.vue');
const AvisAmendementPDF = () => import('../views/amendements/AvisAmendementPDF.vue');
const ProrogationAmendement = () => import('../views/amendements/ProrogationAmendement.vue');
const AnnulationAmendement = () => import('../views/amendements/AnnulationAmendement.vue');
import TestSimpleSearch from '../components/TestSimpleSearch.vue';
import Organisation from '../views/organisations/Organisation.vue';
import UserIndex from '../views/users/UserIndex.vue';
import Profil from '../views/users/Profil.vue';
import Facturation from '../views/finances/Facturation.vue';
import Statistique from '../views/finances/Statistique.vue';
import Finance from '../views/finances/Finance.vue';
import Role from '../views/admin/roles/Role.vue';
import Permission from '../views/admin/permissions/Permission.vue';
import Nbresession from '../views/admin/sessions/Nbresession.vue'
import PrimeEdit from '../views/primes/PrimeEdit.vue';
import Certificat from '../views/certificat/Certificat.vue';
import PrimeIntermediaire from "../views/primes/PrimeIntermediaire.vue";
import NotFoundPage from '../views/NotFoundPage.vue';
import UserList from "../views/users/UserList.vue";
import Courtier from "../views/contrats/Courtier.vue";
import AgentGeneral from "../views/contrats/AgentGeneral.vue";
import ForgotPassword from "../views/auth/ForgotPassword.vue";
import ResetPassword from "../views/auth/ResetPassword.vue";
import AuthentificationCert from "../components/AuthentificationCert.vue";
import VerifCertificat from "../components/VerifCertificat.vue";
import PrimeCotation from "../views/primes/PrimeCotation.vue";
import Apropos from "../views/pages/Apropos.vue";
import Contact from "../views/pages/contact.vue";
import Message from "../views/messages/Message.vue";
const routes = [{
        path: "/",
        name: "Home",
        component: Home
    },
    {
        path: "/dashboard",
        name: "Dashboard",
        component: Dashboard,
        meta: { middleware: true },
    },

    {
        path: "/inscription",
        name: "Inscription",
        component: Inscription,
        meta: {middleware: true },
    },
    {
        path: "/partenaires",
        name: "Partenaire",
        component: Partenaire,
        meta: { middleware: true },
    },
    {
        path: "/partenaires/:id",
        name: "partenaire.show",
        component: PartenaireShow,
        props: true,
        meta: { middleware: true },
    },
    {
        path: "/create-partenaires",
        name: "CreatPartenaire",
        component: CreatePartenaire,
        meta: { middleware: true },
    },
    {
        path: "/assures",
        name: "Assure",
        component: Assure,
        meta: { middleware: true },
    },
    {
        path: "/assures/:id",
        name: "assure.show",
        component: AssureShow,
        props: true,
        meta: { middleware: true },
    },
    {
        path: "/assures/:id/edit",
        name: "assure.edit",
        component: AssureEdit,
         props: true,
        meta: { middleware: true },
    },
    {
        path: "/contrats",
        name: "Contrat",
        component: Contrat,
        meta: { middleware: true },
    },

     {
        path: "/coutiers",
        name: "Courtier",
        component: Courtier,
        meta: { middleware: true },
    },

     {
        path: "/agentgeneral",
        name: "AgentGeneral",
        component: AgentGeneral,
        meta: { middleware: true },
    },

    {
        path: "/contrats/:id/edit",
        name: "contrats.edit",
        component: ContratEdit,
        props: true,
        meta: { middleware: true },
    },

    {
        path: "/contrats/:id/part",
        name: "contrat.Part",
        component: ContratPartenaire,
        props: true,
        meta: { middleware: true },
    },

    {
        path: "/contrats/:id",
        name: "contrats.show",
        component: ContratShow,
        props: true,
        meta: { middleware: true },
    },
    
    {
        path: "/amendements",
        name: "Amendement",
        component: Amendement,
        meta: { middleware: true },
    },

    {
        path: "/amendements/create",
        name: "CreateAmendement",
        component: CreateAmendement,
        meta: { middleware: true },
    },

    {
        path: "/amendements/:id",
        name: "amendements.show",
        component: AmendementShow,
        props: true,
        meta: { middleware: true },
    },

    {
        path: "/amendements/:id/edit",
        name: "amendements.edit",
        component: CreateAmendement,
        props: true,
        meta: { middleware: true },
    },

    {
        path: "/amendements/:id/pdf",
        name: "amendements.pdf",
        component: AvisAmendementPDF,
        props: true,
        meta: { middleware: true },
    },

    {
        path: "/amendements/:id/avis",
        name: "amendements.avis",
        component: AvisAmendement,
        props: true,
        meta: { middleware: true },
    },

    {
        path: "/contrats/prorogation",
        name: "contrats.prorogation",
        component: ProrogationAmendement,
        meta: { middleware: true },
    },

    {
        path: "/contrats/annulation",
        name: "contrats.annulation",
        component: AnnulationAmendement,
        meta: { middleware: true },
    },

    {
        path: "/test-search",
        name: "TestSearch",
        component: TestSimpleSearch,
    },


    {
        path: "/primes",
        name: "Prime",
        component: Prime,
        meta: { middleware: true },
    },

    {
        path: "/createprimes",
        name: "CreatePrime",
        component: CreatePrime,
        meta: { middleware: true },
    },

    {
        path: "/primescontrats/:id",
        name: "primes.edit",
        component: PrimeEdit,
        props: true,
        meta: { middleware: true },
    },

    {
         path: "/primescontrats/:id/prime",
         name: "Inter.cotation",
         component: PrimeIntermediaire,
         props: true,
         meta: { middleware: true, },
     },
    {
        path: "/organisation",
        name: "Organisation",
        component: Organisation,
        meta: { middleware: true },
    },
    {
         path: "/users",
         name: "UserIndex",
         component: UserIndex,
         meta: { middleware: true },
     },

     {
         path: "/facturations",
         name: "Facturation",
         component: Facturation,
         meta: { middleware: true },
    },

    {
         path: "/statistiques",
         name: "Statistique",
         component: Statistique,
         meta: { middleware: true },
     },

     {
         path: "/cotations",
         name: "Cotation",
         component: PrimeCotation,
         meta: { middleware: true },
    },

    {
         path: "/finances",
         name: "Finance",
         component: Finance,
         meta: { middleware: true },
     },

    
    {
        path: "/aform",
        name: "assureform",
        component: Assureform,
    },

    {
        path: "/pform",
        name: "Sinuppartform",
        component: Sinuppartform,
    },

    {
        path: "/login",
        name: "Login",
        component: Login,
    },

    {
        path: "/register",
        name: "Register",
        component: Register,
    },
    {
        path: "/roles",
        name: "Role",
        component: Role,
        meta: { middleware: true },
    },
    {
        path: "/permissions",
        name: "Permission",
        component: Permission,
        meta: { middleware: true },
    },

     {
        path: "/nombre_sessions",
        name: "Nbresession",
        component: Nbresession,
        meta: { middleware: true },
    },

      {  
         path: "/certificat/:id",
         name: "certificat.Print",
         component: Certificat,
          props: true,
         meta: { middleware: true },
    },

    {
         path: "/moi",
         name: "Profil",
         component: Profil,
         meta: {
             middleware: true,
         },
     },
     
    {
         path: "/userslist",
         name: "UserList",
         component: UserList,
         meta: {
             middleware: true,
         },
    },

    {
    path: "/forgot-password",
    name: "ForgotPassword",
    component:ForgotPassword,
    },
    
    {
    path: "/reset-password/:token",
    name: "ResetPassword",
    component:ResetPassword,
    },

     {
    path: "/:catchAll(.*)",
    name: "Not Found",
    component: NotFoundPage,
    },

   {
        path: "/cert/:id/auth",
        name: "VerifCertificat",
        component: VerifCertificat,
        props: true,
    },
     {
        path: "/apropos",
        name: "Apropos",
        component: Apropos,
    },

    {
        path: "/contact",
        name: "Contact",
        component: Contact,
    },

    {
        path: "/message",
        name: "Message",
        component: Message,
        meta: {middleware: true },
    },

    {
        path: "/authcertificate",
        name: "AuthentificationCert",
        component: AuthentificationCert,
        
    },

];

const router = createRouter({
    history: createWebHistory(),
    routes,
    linkActiveClass: "active",
});

router.beforeEach((to, from, next) => {
  const store = UserStore(); // Instanciez le store utilisateur

  if (to.meta.middleware && store.token === 0) {
    next({
      name: 'Home'
    });
  } else if (!to.meta.middleware && store.token !== 0) {
    next({
      name: 'Dashboard'
    });
  } else {
    next();
  }
});

export default router