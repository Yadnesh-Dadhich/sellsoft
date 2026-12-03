<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="sp-3">&nbsp;</div>
                    <div class="sp-3">&nbsp;</div>
                    <div class="sp-3">&nbsp;</div>
                    <div class="container">
                        <div class="row">
                            <div>
                                <apexchart type="line" height="550" :options="linechartOptions" :series="lineseries"></apexchart>
                            </div>
                        </div>
                    </div>

                    <br/><br/><br/>

                    <div class="container">
                        <div class="row">
                            <div class="col">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import Navigation from "../components/Navigation.vue";
import AppFooter from '../components/Footer.vue';
import NavSideBar from '../components/NavSideBar.vue';

export default {
    data() {
        return {
            title: "This is home page",

            lineseries: [
                {
                    name: "Credit Card Bill",
                    data: [10, 41, 35, 51, 49, 62, 69, 91, 100, 0, 0 ,0]
                },
                {
                    name: "Education",
                    data: [30, 55, 75, 20, 15, 80, 99, 52, 148, 0, 0 ,0]
                },
                {
                    name: "EMI",
                    data: [36, 81, 75, 25, 94, 26, 96, 19, 120, 0, 0 ,0]
                }
            ],
            linechartOptions: {
                chart: {
                    height: 350,
                    type: 'line',
                    zoom: {
                        enabled: false
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'straight'
                },
                title: {
                    text: 'Product Trends by Month',
                    align: 'left'
                },
                grid: {
                    row: {
                        colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                        opacity: 0.5
                    },
                },
                xaxis: {
                    categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                }
            },
        };
    },

    components: {
        Navigation,
        AppFooter,
        NavSideBar
    },

    computed: {

    },

    methods: {
        
    },

    mounted() {
        
    },
};
</script>
<style scoped>
    .template-loader-indicator {
        border: 16px solid #f3f3f3;
        border-top: 16px solid #3498db;
        border-radius: 50%;
        width: 136px;
        height: 136px;
        -webkit-animation: spin 2s linear infinite;
        animation: spin 2s linear infinite;
        position: relative;
        top: 200px;
        margin: auto;
    }
    @-webkit-keyframes spin {
       0% { -webkit-transform: rotate(0deg); }
        100% { -webkit-transform: rotate(360deg); }
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .blackground {
        position: fixed;
        z-index: 50;
        padding-top: 100px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4);
        display: none;
    }

</style>
