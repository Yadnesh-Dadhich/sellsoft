<template>
    <section class="main-wrapper">
        <nav-side-bar></nav-side-bar>
        <div class="main-wrapper__container">
            <Navigation component-name="Contacts" :route="$route.fullPath"></Navigation>
            <div class="main-wrapper__aside">
                <div class="table-wrapp card">
                    <div class="card-ttl">
                        <h5>Contacts</h5>
                        <div class="dotsDD dropdown">
                            <a class="nav-link dropdown-toggle btn-icon no-arrow" href="#exampleInputEmail1" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                                <i class="bi bi-three-dots-vertical"></i>
                            </a> 
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <router-link v-if="can('Add Contact')" to="/contact/addContact" class="dropdown-item">
                                        <i class="bi bi-plus-circle"></i> Add New
                                    </router-link>
                                </li>
                                <li>
                                    <a v-if="can('Import Contact')" @click="openImportModal" href="#" class="dropdown-item">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Import
                                    </a>
                                </li>
                                <li>
                                    <a v-if="can('Export Contacts')" href="#" class="dropdown-item" @click="exportToExcel">
                                        <i class="bi bi-file-earmark-arrow-up"></i> Export
                                    </a>
                                </li>
                                <li>
                                    <router-link v-if="can('Import Contact')" to='/import-error-log/Contacts'
                                        class="dropdown-item"><i class="bi bi-list"></i>Import Errors list
                                    </router-link>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-wrapp__inner">
                        <div class="tbl-top">
                            <div class="tbl-top__search">
                                <i class="bi bi-search"></i>
                                <contact-search @onSearchFormSubmit="search" @onSearchFormReset="resetSearch"></contact-search>
                            </div>
                        </div>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                        <div id="ErrorMessage" style="display: none" class="alert alert-danger">
                            <strong>Error! </strong>Something Went Wrong...
                        </div>
                        <div id="SuccessMessage" style="display: none" class="alert alert-success">
                            <strong>Success! </strong>Record Successfully deleted.
                        </div>
                        <table id="tbl-contacts" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <colgroup>
                                <col style="width: 5%">
                                <col style="width: 30%">
                                <col style="width: 25%">
                                <col style="width: 10%">
                                <col style="width: 10%">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">Name/Email/Phone</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in dataObject" v-bind:key="index"
                                    :style="[item.withdraw_status ? { 'background-color': '#ffcccc' } : {}]">
                                    <td>{{ paginationData.from + index }}</td>
                                    <td>
                                        <p class="h6">{{ item.first_name }}&nbsp;{{ item.last_name }}</p>
                                        <div>{{ item.email }}</div>
                                        <div><small>{{ item.mobile_no }}</small></div>
                                    </td>
                                    <td>{{ item.description }}</td>
                                    <td>{{ item.title }}</td>
                                    <td>
                                        <router-link
                                            :to="{ name: 'viewContact', params: { id: item.id }, query: { page: encodedUrl } }"
                                            v-if="can('Contact')" class="btn-view">
                                            <i class="bi bi-eye"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <router-link :to="{ name: 'editContact', params: { id: item.id }, query: { page: encodedUrl } }"
                                            v-if="can('Edit Contact')" class="btn-edit">
                                            <i class="bi bi-pencil"></i>
                                        </router-link>
                                        &nbsp;&nbsp;
                                        <button type="button" v-if="can('Delete Contact')" @click="openDeletePopup(item)"
                                            class="btn-delete"><i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <pagination-nav :pagination-data="paginationData" @paginate="goToPage"></pagination-nav>
                    </div> 
                </div>
            </div>
            <!-- Delete Modal -->
            <contact-delete :selected-contact="selectedContact" @onClose="cancelDelete"
                @onContactDelete="deleteContact"></contact-delete>
            <!-- Import Modal -->
            <import-page :import-details="importDetails" @reload="reloadContactList()"></import-page>
            <app-footer></app-footer>
        </div>
    </section>
</template>

<script>
import { mapActions } from 'vuex';
import { mapGetters } from 'vuex';
import { mapMutations } from 'vuex';
import Navigation from '../../components/Navigation.vue';
import ImportPage from '../../components/ImportPage.vue'
import PaginationNav from '../../components/PaginationNav.vue';
import AppFooter from '../../components/Footer.vue';
import ContactDelete from './ContactDelete.vue';
import ContactSearch from './ContactSearch.vue';
import { useCookies } from "vue3-cookies";
import NavSideBar from '../../components/NavSideBar.vue';
const { cookies } = useCookies();

export default {
    data() {
        return {
            dataObject: [],
            paginationData: {},
            paginationUrl: '',
            searchQuery: {
                name: '',
                email: '',
            },
            selectedContact: {},
            pageUrl: '',
            encodedUrl: '',
            appUrl: process.env.MIX_APP_URL,
            importDetails: {
                moduleName: 'Contact',
                url: this.$store.getters['getAppApiUrl'] + '/import-contacts',
                templateLink: process.env.MIX_ASSET_URL + '/import_templates/contact_import_template.xlsx'
            }
        };
    },
    components: {
        Navigation,
        PaginationNav,
        AppFooter,
        ContactSearch,
        ContactDelete,
        ImportPage,
        NavSideBar,
    },
    computed: {},

    beforeMount() {
        if (this.$route.query.page) {
            this.pageUrl = atob(this.$route.query.page);
            history.pushState({}, null, this.appUrl + this.$route.path + '#');
        }
    },
    async mounted() {
        window.scroll(0, 0);
        this.paginationUrl = this.$store.getters['getAppApiUrl'] + '/contact';
        this.reloadContactList();
    },
    methods: {
        ...mapActions({
            contactList: 'contact/contactList',
            contactDelete: 'contact/contactDelete',
        }),
        ...mapMutations({}),
        ...mapGetters({}),

        openImportModal() {
            $('#importsModal').modal('show');
        },
        async reloadContactList(edit) {
            if(edit){
                this.pageUrl = atob(this.encodedUrl);
            }
            try {
                this.gIndicator('start');
                let payload = { url: this.pageUrl == '' ? this.getPaginationURL(this.paginationUrl, this.searchQuery) : this.pageUrl };
                const res = await this.contactList(payload);
                this.dataObject = res.data.data;
                this.paginationData = res.data;
                if(this.paginationData.data.length <= 0 && this.paginationData.total != 0){
                    this.pageUrl = this.paginationData.last_page_url;
                    this.reloadContactList();
                }
                this.pageUrl = res.config.url;
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.encodedUrl = btoa(this.pageUrl);
                this.pageUrl = '';
                this.gIndicator('stop');
            }
        },

        goToPage(url) {
            if (url) {
                this.paginationUrl = url;
                this.reloadContactList();
            }
        },

        openDeletePopup(selectedContact) {
            this.selectedContact = selectedContact;
            $('#deleteContactModal').modal('show');
        },

        cancelDelete(selectedContact) {
            this.selectedContact = selectedContact;
        },

        async deleteContact(selectedContact) {
            try {
                this.gIndicator('start');
                await this.contactDelete(selectedContact);
                await this.reloadContactList(true);
                $('#SuccessMessage').show();
                window.scroll({
                    top: 100,
                    left: 100,
                    behavior: "smooth",
                });
                setTimeout(function () {
                    $('#SuccessMessage').hide();
                }, 4000);
            } catch (error) {
                console.log('Error', error);
                $('#ErrorMessage').show();
                window.scroll({
                    top: 100,
                    left: 100,
                    behavior: "smooth",
                });
                setTimeout(function () {
                    $('#ErrorMessage').hide();
                }, 4000);
            } finally {
                this.gIndicator('stop');
                $('#deleteContactModal').modal('hide');
            }
        },

        async search(searchQuery) {
            this.searchQuery.name = searchQuery.name;
            this.searchQuery.email = btoa(searchQuery.email);
            if (searchQuery && typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadContactList();
        },

        async resetSearch() {
            this.searchQuery.name = '';
            this.searchQuery.email = '';
            if (typeof (this.paginationUrl) === 'object') {
                this.paginationUrl.search = '';
            }
            await this.reloadContactList();
        },
        async exportToExcel() {
            try {
                this.gIndicator('start');
                let fileName = 'ContactListExport.xlsx';
                let formData = new FormData();
                if (this.searchQuery.hasOwnProperty('name')) {
                    formData.append('name', this.searchQuery.name);
                }
                if (this.searchQuery.hasOwnProperty('email')) {
                    formData.append('email', this.searchQuery.email);
                }

                await axios.post(
                    this.$store.getters['getAppApiUrl'] + '/contact-export', formData,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    },
                    {
                        responseType: 'blob'
                    }
                ).then(res => {
                    const link = document.createElement('a');
                    link.href = process.env.MIX_ASSET_URL + '/storage/export_excel/' + fileName;
                    link.setAttribute('download', fileName);
                    document.body.appendChild(link);
                    link.click();
                }).catch(e => {
                    console.log('Error Message', e);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {
                this.gIndicator('stop');
            }
        },
    },
};
</script>