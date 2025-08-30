<script setup>
import { Link } from '@inertiajs/vue3';
import { ArchiveBoxIcon, BuildingLibraryIcon, ChatBubbleLeftRightIcon, GlobeAltIcon, HomeIcon, ReceiptPercentIcon, Cog6ToothIcon, ArrowDownTrayIcon  } from '@heroicons/vue/24/solid'
import { onMounted, ref } from 'vue';
import { useBusinessStore } from '../store/businessStore';
import { useReloadStore } from '../store/useReloadStore';
import axios from 'axios';



const businessImage = ref('');
const businessName = ref('');


const businessStore = useBusinessStore();
const reloadStore = useReloadStore();
const { state } = businessStore;

onMounted(() => {
  businessStore.fetchBusinessData();
});

async function getWebsiteInfo(){
    const response_userId = await axios.get('/user-id');
        const userId = response_userId.data.user_id;
        console.log(userId);

        const getBusinessInfo = await axios.get('/api/business_info', {
            params: {user_id: userId}
        });
        console.log(getBusinessInfo.data);

        if(getBusinessInfo.data.business_image){
        businessImage.value = `/storage/business_logos/${getBusinessInfo.data.business_image}`;
        isLoading.value = false;
    }
        businessName.value = getBusinessInfo.data.business_Name;
        
    }


    function navigateAndHiddenReload(routeName) {
    window.addEventListener('beforeunload', function listener() {
        window.removeEventListener('beforeunload', listener);
        localStorage.setItem('reloadAfterNavigation', 'true');
    });
    window.location.href = route(routeName);
    }

    // function navigateAndHiddenReload(routeName) {

    //         // Navigate to the new page
    //         window.location.href = route(routeName);

    //         // Set up a listener for when the page becomes hidden (during reload)
    //         document.addEventListener('visibilitychange', function listener() {
    //             if (document.visibilityState === 'hidden') {
    //                 document.removeEventListener('visibilitychange', listener);
    //                 window.location.reload(true); // Reload the page
    //             }
    //         });
        
    // }


// Reset the reloadOnce counter when you navigate away or on another condition
function resetReloadOnce() {
    localStorage.removeItem('reloadOnce');
}


</script>

<template>
   <div style="background-color: #1a202c;" class="sidebar fixed sm:relative sm:translate-x-0 -translate-x-full">
        <div class="logo text-white">
            <div class="items-center flex flex-col text-center pt-5 px-10" v-if="state.isLoading">
                <img :src="'/storage/business_logos/' + state.businessImage" :alt="state.businessName">
                    <p>Default Name</p>
            </div>
            <div v-else class="items-center flex flex-col text-center pt-5" >
                <img :src="'/storage/business_logos/' + state.businessImage" :alt="state.businessName">
                <h1>{{ state.businessName }}</h1>
            </div>
        </div>

    <nav>
      <ul>
        <!-- Dashboard -->
        <li class="flex items-center mb-4">
          <Link :href="route('home')" :class="{ active: route().current('home') }">
            <!-- Home.svg -->
            <svg viewBox="0 0 45 40" xmlns="http://www.w3.org/2000/svg">
              <path d="M1 22L23 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M5.70703 19.7072L22.707 2.70715" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M5.70703 19.7072L5.70703 38.7072" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M39.707 19.7072L22.707 2.70715" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M39.707 19.7072V38.7072" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M27.707 38.7072H39.707" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M27.707 38.7072V25.7072" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M18.707 25.7072L27.707 25.7072" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M18.707 25.7072V38.7072" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M5.70703 38.7072L18.707 38.7072" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M43.707 21.7072L23 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span class="ml-3">Dashboard</span>
          </Link>
        </li>

        <!-- Website -->
        <li class="flex items-center mb-4">
          <Link :href="route('website')" :class="{ active: route().current('website') }">
            <!-- Website.svg -->
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                <path d="M2 12h20" stroke="currentColor" stroke-width="2" fill="none"/>
                <path d="M12 2a15 15 0 010 20a15 15 0 010-20z" stroke="currentColor" stroke-width="2" fill="none"/>
            </svg>

            <span class="ml-3">Website Analytics</span>
          </Link>
        </li>

        <!-- Chats -->
        <li class="flex items-center mb-4">
          <Link :href="route('chats')" :class="{ active: route().current('chats') }">
            <!-- Chats.svg -->
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M4 4h16v12H5.17L4 17.17V4z" stroke="currentColor" stroke-width="2" fill="none"/>
              <path d="M8 10h8M8 7h8" stroke="currentColor" stroke-width="2"/>
            </svg>
            <span class="ml-3">Chats</span>
          </Link>
        </li>

        <!-- Inventory -->
        <li class="flex items-center mb-4">
          <a href="#" @click.prevent="navigateAndHiddenReload('inventory')" :class="{ active: route().current('inventory') }">
            <!-- Inventory.svg -->
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="2" fill="none"/>
              <path d="M3 10h18" stroke="currentColor" stroke-width="2"/>
            </svg>
            <span class="ml-3">Inventory</span>
          </a>
        </li>

        <!-- Invoice -->
        <li class="flex items-center mb-4">
          <Link :href="route('invoice')" :class="{ active: route().current('invoice') }">
            <!-- Receipt.svg -->
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M6 2h12v20l-3-2-3 2-3-2-3 2V2z" stroke="currentColor" stroke-width="2" fill="none"/>
              <path d="M9 8h6M9 12h6" stroke="currentColor" stroke-width="2"/>
            </svg>
            <span class="ml-3">Invoice</span>
          </Link>
        </li>

        <!-- Finance -->
        <li class="flex items-center mb-4">
          <Link :href="route('finance')" :class="{ active: route().current('finance') }">
            <!-- Finance.svg -->
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="2" fill="none"/>
              <path d="M8 14v2M12 10v6M16 8v8" stroke="currentColor" stroke-width="2"/>
            </svg>
            <span class="ml-3">Expenses</span>
          </Link>
        </li>

        <!-- Settings -->
        <li class="flex items-center mb-4">
          <Link :href="route('BusinessInfo')" :class="{ active: route().current('BusinessInfo') }">
            <!-- Settings.svg -->
            <svg viewBox="0 0 77 77" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <mask id="settings-gear-hole">
                <rect width="77" height="77" fill="#fff"/>
                <circle cx="38" cy="39" r="8" fill="#000"/>
                </mask>
            </defs>
            <path
                d="M34.2362 18.8758C35.2627 14.3318 41.7373 14.3318 42.7638 18.8758C43.429 21.8209 46.8086 23.2207 49.3614 21.6087C53.3004 19.1213 57.8787 23.6996 55.3913 27.6386C53.7793 30.1914 55.1791 33.571 58.1242 34.2362C62.6682 35.2627 62.6682 41.7373 58.1242 42.7638C55.1791 43.429 53.7793 46.8086 55.3913 49.3614C57.8787 53.3004 53.3004 57.8787 49.3614 55.3913C46.8086 53.7793 43.429 55.1791 42.7638 58.1242C41.7373 62.6682 35.2627 62.6682 34.2362 58.1242C33.571 55.1791 30.1914 53.7793 27.6386 55.3913C23.6996 57.8787 19.1213 53.3004 21.6087 49.3614C23.2207 46.8086 21.8209 43.429 18.8758 42.7638C14.3318 41.7373 14.3318 35.2627 18.8758 34.2362C21.8209 33.571 23.2207 30.1914 21.6087 27.6386C19.1213 23.6996 23.6996 19.1213 27.6386 21.6087C30.1914 23.2207 33.571 21.8209 34.2362 18.8758Z"
                fill="currentColor"
                mask="url(#settings-gear-hole)"
            />
            </svg>
            <span class="ml-2">Business Information</span>
          </Link>
        </li>

        <!-- Backup -->
        <li class="flex items-center mb-4">
          <Link :href="route('backup-main')" :class="{ active: route().current('backup-main') }">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 8v4l3 3M20 12a8 8 0 11-16 0 8 8 0 0116 0z" stroke="currentColor" stroke-width="2" fill="none"/>
            </svg>
            <span class="ml-2">Backup and<br>Restore</span>
          </Link>
        </li>
      </ul>
    </nav>
  </div>
</template>



<style scoped>
.sidebar {
  width: 250px;
  transition: all 0.3s ease;
  z-index: 100;
  height: 150vh;
  box-shadow: 2px 0px 12px rgba(0, 0, 0, 0.1);
}

.sidebar h1 {
    font-size: 1.25rem;
    color: #f0f0f0;
    text-align: center;
    margin-top: 1rem;
}

nav ul {

    margin-top: 1rem;
    display: flex;
    flex-direction: column; 
    align-items: center; 
}

nav ul li {
    list-style-type: none;
    margin: 0;
    width: 100%; 
}

nav ul li a {
    width: 100%;
    justify-content: flex-start;
    text-decoration: none;
    color: #f0f0f0;
    font-size: 1rem;
    display: flex;
    align-items: center;
    padding-left: 50px;
    padding: 0.75rem 1rem;
    transition: background-color 0.2s ease-in-out;
}
nav ul li a svg {
  margin-right: 10px;
  margin-left: 37px;
  width: 30px;
  height: 30px;
}

nav ul li a.active,
nav ul li a:hover {
  background-color: #ddd;
  color: #202c34;
}


nav ul li a {
  width: 100%;
  display: flex;
  align-items: center;
  text-decoration: none;
  color: #f0f0f0;
  font-size: 1rem;
  padding: 0.75rem 1rem;
  transition: background-color 0.2s ease-in-out;
}

nav ul li a span {
    display: inline-block; 
    width: calc(100% - 50px); 
    text-align: left; 
}



.logo {
    text-align: center;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center; 
}
.logo img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    margin-bottom: 10px; 
    background-color: white;
}
.logo h1 {
    font-size: 1.5em;
    margin: 0; 
}

.logo p {
    font-size: 1.5em;
    margin: 0; 
}

.active {
    background-color: #ddd;
    color: #202c34;
}






</style>
