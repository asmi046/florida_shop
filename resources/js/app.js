import './bootstrap';

import { createApp } from 'vue/dist/vue.esm-bundler';

import Splide from '@splidejs/splide';
import { Video } from '@splidejs/splide-extension-video';

window.Splide = Splide;
window.SplideVideo = Video;

import Review from './components/Reviews/Review.vue'
import BascetCounter from "./components/bascet/BascetCounter.vue"
import BascetAndCounter from "./components/bascet/BascetAndCounter.vue"
import MapInPage from "./components/MapInPage.vue"
import ModalWindow from "./components/ModalWindow.vue"
import Bascet from "./components/bascet/Bascet.vue"
import CartDrawer from "./components/bascet/CartDrawer.vue"
import OneClickBuyWindow from "./components/OneClickBuyWindow.vue"

import ToBascetBtnPage from './components/ToBascetBtnPage.vue'
import TovarDataSend from './components/TovarDataSend.vue'
import CookiesWarning from "./components/CookiesWarning.vue"

import axios from 'axios'

import VueAxios from 'vue-axios'

import './sliders.js'
import './scroll.js'

const glightboxOptions = {
    touchNavigation: true,
    loop: false,
    draggable: true,
    autoplayVideos: true,
    plyr: {
        config: {
            ratio: '9:16',
        },
    },
    openEffect: 'zoom',
    closeEffect: 'zoom',
    cssText: {
        '.gslide': {
            'background-color': '#000',
        }
    }
}

let videoLightbox = null
let lightboxModulePromise = null

// JS и CSS лайтбокса подгружаются только при первом клике на видео.
// Делегирование нужно, потому что Vue перерисовывает карточки внутри #global_app.
document.addEventListener('click', async (event) => {
    const trigger = event.target.closest('.glightbox')
    if (!trigger) return

    event.preventDefault()

    try {
        if (!lightboxModulePromise) {
            lightboxModulePromise = Promise.all([
                import('glightbox'),
                import('glightbox/dist/css/glightbox.css'),
            ])
        }

        const [{ default: Glightbox }] = await lightboxModulePromise

        if (!videoLightbox) {
            videoLightbox = Glightbox({ ...glightboxOptions, elements: [] })
        }

        videoLightbox.settings.elements = [trigger]
        videoLightbox.elements = []
        videoLightbox.reload()
        videoLightbox.open(trigger)
    } catch (error) {
        lightboxModulePromise = null
        console.error('Не удалось загрузить видео-лайтбокс', error)
    }
})

import { VMaskDirective } from 'v-slim-mask'

import { store } from "./storage"
import { useStore } from 'vuex'

// Импорт Maskito
import { Maskito } from '@maskito/core';
import phoneMaskOptions from './mask';

const global_app = createApp({
    components: {
        Review,
        TovarDataSend,
        MapInPage,
        ModalWindow,
        Bascet,
        CartDrawer,
        OneClickBuyWindow,
        BascetCounter,
        BascetAndCounter,
        ToBascetBtnPage,
        CookiesWarning
    },

    setup() {
        const store = useStore()

        store.dispatch('initialBascet');
    }
})

global_app.use(VueAxios, axios)
global_app.use(store)
global_app.directive('mask', VMaskDirective)
// Директива для маски телефона
global_app.directive('phone-mask', {
    mounted(el) {
        // Создаем экземпляр Maskito для элемента
        new Maskito(el, phoneMaskOptions);
    }
})
global_app.mount("#global_app");

let productListApp = null
window.mountProductList = (element) => {
    if (productListApp) {
        productListApp.unmount()
        productListApp = null
    }

    productListApp = createApp({
        components: { ToBascetBtnPage }
    })
    productListApp.use(store)
    productListApp.mount(element)
}
