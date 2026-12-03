import axios from 'axios';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    async changePassword(context, payload) {
        try {
            return await axios.patch(
                context.rootGetters.getAppApiUrl + '/user/change-password',
                payload,
                {
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                return e.response
            });
        } catch (error) {
            if (error.response) {
                return error.response
            } else if (error.request) {
                return error.request
            } else {
                return error
            }
        }
    },

    async usersList(context) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/users/list',
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    return res;
                }).catch(e => {
                    console.log('Error in get users api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    }
}
