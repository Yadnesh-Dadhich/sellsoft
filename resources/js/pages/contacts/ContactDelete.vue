<template>
    <section>
        <div class="modal fade" id="deleteContactModal" tabindex="-1" aria-labelledby="deleteContactModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteContactModalLabel">Delete Contact</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h5 v-if="isUsed"><b>{{ selectedContact.first_name + ' ' + selectedContact.last_name }}</b> is used
                            in
                            multiple tables if you
                            click delete it will be removed everywhere</h5>
                        <h5>Are you sure, you want to <u style="color: red;">DELETE</u> this Contact?</h5>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            @click="cancel">Close</button>
                        <button type="button" class="btn btn-danger" v-if="can('Delete Contact')" @click="deleteContact">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();
export default {
    props: ['selectedContact'],
    data() {
        return {
            isUsed: false,
            resetContact: null,
        };
    },
    components: {},
    computed: {},
    watch: {
        selectedContact() {
            if (this.selectedContact == null) {
                this.isUsed = false;
            }
            if (this.selectedContact) {
                this.getUses(this.selectedContact.id);
            }
        }
    },
    mounted() { },
    methods: {

        async getUses(id) {
            try {
                await axios.get(
                    this.$store.getters['getAppApiUrl'] + '/contact/use/' + id,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + cookies.get('access_token')
                        }
                    }
                ).then(res => {
                    this.isUsed = res.data.contact;
                }).catch(e => {
                    console.log('Error Message', e);
                });
            } catch (error) {
                console.log('Error', error);
            } finally {

            }
        },
        deleteContact() {
            this.$emit("onContactDelete", this.selectedContact);
            this.isUsed = false;
        },
        cancel() {
            this.$emit("onClose", this.resetContact);
        }
    },
};
</script>