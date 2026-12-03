import axios from 'axios';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    async contactList(context, payload) {
        try {
            return await axios.get(
                payload.url,
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    return res;
                }).catch(e => {
                    console.log('Error in get contact api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    },
    async contactDelete(context, payload) {
        try {
            return await axios.delete(
                context.rootGetters.getAppApiUrl + '/contact/' + parseInt(payload.id),
                {
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in delete contact api call', e);
            });
        } catch (error) {
            console.log('Error', error);
        }
    },
    async getContact(context, payload) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/contact/' + parseInt(payload),
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in get contact api call', e);
            })
        } catch (error) {
            console.log('Error', error);
        }
    },
    async getContactsList(context, payload) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/contact'+'?dropdown=true',
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    return res;
                }).catch(e => {
                    console.log('Error in get contact api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    },
}