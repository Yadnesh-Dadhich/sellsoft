import mutations from './mutations.js'
import actions from './actions.js'
import getters from './getters.js'
import Form from 'vform';

export default {
    namespaced: true,
    state() {
        return {
            formData: {},
        }
    },
    mutations: mutations,
    actions: actions,
    getters: getters
}
